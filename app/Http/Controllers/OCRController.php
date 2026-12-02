<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class OCRController extends Controller
{
    public function scan(Request $request)
    {
        $fullPath = null;
        $tempCleanPath = null;

        try {
            $this->terminalLog('OCR START: menerima request scan.');
            if (!$request->hasFile('image')) {
                $this->terminalLog('OCR GAGAL: field image tidak ditemukan.');
                return response()->json(['success' => false, 'message' => 'File gambar tidak ditemukan'], 400);
            }

            $image = $request->file('image');
            $filename = time() . '.png'; 
            $path = $image->storeAs('ocr_temp', $filename, 'public');
            $fullPath = storage_path('app/public/' . $path);
            $this->terminalLog('OCR FILE: ' . $fullPath . ' (' . filesize($fullPath) . ' bytes).');
            
            $cleanFilename = 'ready_' . $filename;
            $tempCleanPath = storage_path('app/public/ocr_temp/' . $cleanFilename);

            // Tambahkan jalur Tesseract dan ImageMagick yang umum di Windows
            $tesseractPaths = [
                'C:\\Program Files\\Tesseract-OCR',
                'C:\\Program Files (x86)\\Tesseract-OCR'
            ];
            $imagemagickPaths = [
                'C:\\Program Files\\ImageMagick-7.1.1-Q16',
                'C:\\Program Files\\ImageMagick-7.1.0-Q16',
                'C:\\Program Files\\ImageMagick-7.1.1-Q16-HDRI',
                'C:\\Program Files\\ImageMagick-7.0.10-Q16'
            ];
            $pathsToAdd = implode(';', array_merge($tesseractPaths, $imagemagickPaths));
            putenv('PATH=' . getenv('PATH') . ';' . $pathsToAdd);

            // ==========================================================
            // 🧠 DYNAMIC PREPROCESSING: OPTIMASI GAMBAR TANPA MENGERUS TEKS
            // ==========================================================
            $magickExitCode = 1;
            try {
                // Receipt text is usually small; enlarge and clean it before OCR.
                $processMagick = new Process([
                    'magick', $fullPath,
                    '-auto-orient',
                    '-colorspace', 'Gray',
                    '-resize', '300%',
                    '-deskew', '40%',
                    '-contrast-stretch', '1%x1%',
                    '-sharpen', '0x1',
                    '-strip',
                    $tempCleanPath
                ]);
                $processMagick->setTimeout(60);
                $processMagick->run();
                $magickExitCode = $processMagick->getExitCode();
                $this->terminalLog('IMAGEMAGICK: exit=' . $magickExitCode . ', output=' . trim($processMagick->getErrorOutput()));
            } catch (\Exception $e) {
                $this->terminalLog('IMAGEMAGICK EXCEPTION: ' . $e->getMessage());
                // Jika ImageMagick gagal/tidak tersedia, fallback ke gambar asli
            }

            $targetImagePath = (file_exists($tempCleanPath) && filesize($tempCleanPath) > 0) 
                ? $tempCleanPath 
                : $fullPath;
            $this->terminalLog('OCR TARGET: ' . $targetImagePath . ' (' . filesize($targetImagePath) . ' bytes).');
            $this->terminalLog('PREPROCESSING CONFIG: auto-orient=aktif, grayscale=Gray, resize=300%, deskew=40%, contrast-stretch=1%x1%, sharpen=0x1, strip=aktif.');
            $this->logImageQuality($fullPath, $targetImagePath);

            // ==========================================================
            // 🚀 OCR DENGAN MULTI-PASS & FALLBACK LANGUAGE
            // ==========================================================
            $rawOutput = $this->runTesseractOCR($targetImagePath);

            // Jika hasil dari gambar yang diproses sedikit/kosong, coba dengan gambar asli
            if (strlen(trim($rawOutput)) < 30 && $targetImagePath !== $fullPath) {
                $rawOutputOriginal = $this->runTesseractOCR($fullPath);
                if (strlen(trim($rawOutputOriginal)) > strlen(trim($rawOutput))) {
                    $rawOutput = $rawOutputOriginal;
                }
            }

            $data = $this->extractData($rawOutput);
            // Simpan hasil murni OCR sebelum nilai yang kosong dihitung otomatis.
            $ocrDetectedData = $data;
            $this->terminalLog('OCR RAW TEXT (' . strlen($rawOutput) . ' chars): ' . preg_replace('/\s+/', ' ', trim($rawOutput)));
            $this->terminalLog('OCR EXTRACTED: ' . json_encode($data, JSON_UNESCAPED_UNICODE));

            if (empty($data['nama_produk']) && empty($data['volume_liter']) && empty($data['total_harga'])) {
                $this->terminalLog('OCR RESULT: GAGAL - tidak ada field yang berhasil diekstrak.');
                return response()->json([
                    'success' => false,
                    'message' => 'Data struk belum terbaca. Silakan foto ulang dengan seluruh teks terlihat jelas.',
                ], 422);
            }
            
            // ==========================================================
            // 🧠 POST-PROCESSING: AUTO-CALCULATION & SMART CORRECTION
            // Isi field yang dapat dihitung hanya sebagai bantuan, bukan sebagai bukti OCR.
            // ==========================================================
            if (!empty($data['nama_produk'])) {
                // Standarisasi nama produk agar berawalan huruf besar (Title Case)
                $data['nama_produk'] = ucwords(strtolower($data['nama_produk']));
            }

            // Tentukan harga per liter standar berdasarkan produk untuk perhitungan silang
            $pricesPerLiter = [
                'Pertalite' => 10000,
                'Pertamax' => 12950,
                'Pertamax Turbo' => 14475,
                'Dexlite' => 14550,
                'Solar' => 6800,
                'Pertamina Dex' => 15100
            ];
            
            $pricePerLiter = $pricesPerLiter[$data['nama_produk']] ?? 10000;

            // Jangan menebak volume dari total harga. Jika angka volume pada
            // struk gagal terbaca, hasil seperti 6.47 liter dapat terlihat
            // valid padahal berbeda dari angka yang tercetak.
            if (!empty($data['volume_liter']) && empty($data['total_harga'])) {
                $calcPrice = floatval($data['volume_liter']) * $pricePerLiter;
                $data['total_harga'] = (string) intval($calcPrice);
            }

            // Gunakan confidence asli dari Tesseract TSV.
            $tesseractConfidence = $this->getTesseractConfidence($targetImagePath);
            $qualityDetails = $this->calculateConfidence($rawOutput, $tesseractConfidence, $ocrDetectedData);
            $confidence = $qualityDetails['score'];
            $this->terminalLog('OCR CONFIDENCE: ' . $confidence . '%, quality=' . $this->getQualityStatus($confidence));
            $this->terminalLog('OCR ACCURACY DETAIL: ' . json_encode($qualityDetails, JSON_UNESCAPED_UNICODE));
            $this->terminalLog('OCR EXPLANATION: skor dihitung dari rata-rata confidence kata Tesseract, kelengkapan field yang benar-benar terbaca sebelum auto-fill, dan panjang teks hasil OCR.');
            $this->logQualityRecommendations($rawOutput, $tesseractConfidence, $ocrDetectedData, $qualityDetails['score']);

            // ==========================================================
            // 📊 HITUNG SKOR RATA-RATA PENGUJIAN KOMPREHENSIF
            // ==========================================================
            $testEvaluation = $this->calculateTestAccuracyScore(
                $fullPath, 
                $tempCleanPath, 
                $magickExitCode, 
                $tesseractConfidence, 
                $ocrDetectedData
            );

            $this->terminalLog('OCR RESULT: BERHASIL. Skor Rata-Rata Pengujian=' . $testEvaluation['total_score'] . '%');

            return response()->json([
                'success' => true,
                'extracted_data' => $data,
                'test_evaluation' => $testEvaluation, // Menyertakan nilai rata-rata di respons JSON API
            ], 200);
            
        } catch (\Exception $e) {
            $this->terminalLog('OCR EXCEPTION: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menghitung Skor Pengujian Komprehensif (Kamera, ImageMagick, Tesseract, Ekstraksi)
     */
   /**
     * Menghitung Skor Pengujian Komprehensif (Kamera, ImageMagick, Tesseract, Ekstraksi)
     */
    private function calculateTestAccuracyScore($originalPath, $processedPath, $magickExitCode, $tesseractConfidence, array $data)
    {
        // 1. Skor Kualitas Kamera / Foto (Bobot: 20%)
        [$width, $height] = @getimagesize($originalPath) ?: [0, 0];
        $megapixels = ($width * $height) / 1000000;
        $fileSizeKb = filesize($originalPath) / 1024;
        
        $cameraScore = 100;
        if ($width < 1000 || $height < 1000) $cameraScore -= 30;
        if ($megapixels < 1.5) $cameraScore -= 30;
        if ($fileSizeKb < 100) $cameraScore -= 40;
        $cameraScore = max(0, $cameraScore);

        // 2. Skor Preprocessing ImageMagick (Bobot: 15%)
        $magickScore = 0;
        if ($magickExitCode === 0 && file_exists($processedPath) && filesize($processedPath) > 0) {
            $magickScore = 100; 
        } elseif (file_exists($originalPath)) {
            $magickScore = 50;  // Fallback ke gambar asli
        }

        // 3. Skor Tesseract Confidence (Bobot: 45%)
        $tesseractScore = $tesseractConfidence !== null ? min(100, max(0, (float) $tesseractConfidence)) : 0;

        // 4. Skor Kelengkapan Ekstraksi Data (Bobot: 20%)
        $filledFields = count(array_filter($data, static fn ($val) => $val !== ''));
        $extractionScore = ($filledFields / 3) * 100;

        // --- RUMUS AKHIR RATA-RATA KOMPOSIT ---
        $totalScore = round(
            ($cameraScore * 0.20) + 
            ($magickScore * 0.15) + 
            ($tesseractScore * 0.45) + 
            ($extractionScore * 0.20), 
            2
        );

        // 🖨️ Cetak rincian persentase ke Terminal/Log Laravel
        $this->terminalLog("==================================================");
        $this->terminalLog("📊 LAPORAN EVALUASI AKURASI PENGUJIAN OCR:");
        $this->terminalLog("   - Kualitas Kamera (20%)       : " . $cameraScore . "%");
        $this->terminalLog("   - Preprocessing Magick (15%)  : " . $magickScore . "%");
        $this->terminalLog("   - Tesseract Confidence (45%)  : " . round($tesseractScore, 2) . "%");
        $this->terminalLog("   - Kelengkapan Ekstraksi (20%) : " . $extractionScore . "%");
        $this->terminalLog("   ----------------------------------------------");
        $this->terminalLog("   ⭐ SKOR RATA-RATA TOTAL       : " . $totalScore . "% (" . $this->getQualityStatus($totalScore) . ")");
        $this->terminalLog("==================================================");

        return [
            'total_score' => $totalScore,
            'status_kualitas' => $this->getQualityStatus($totalScore),
            'components' => [
                'kualitas_kamera' => $cameraScore,
                'preprocessing_imagemagick' => $magickScore,
                'tesseract_confidence' => round($tesseractScore, 2),
                'kelengkapan_ekstraksi' => $extractionScore,
            ]
        ];
    }

    private function terminalLog($message)
    {
        $line = '[OCR] ' . date('Y-m-d H:i:s') . ' ' . $message;
        error_log($line);
        Log::debug($line);
    }

    private function logImageQuality($originalPath, $processedPath)
    {
        [$width, $height] = getimagesize($originalPath) ?: [0, 0];
        [$processedWidth, $processedHeight] = getimagesize($processedPath) ?: [0, 0];
        $megapixels = round(($width * $height) / 1000000, 2);

        $this->terminalLog('IMAGE QUALITY: original=' . $width . 'x' . $height . ' (' . $megapixels . ' MP), processed=' . $processedWidth . 'x' . $processedHeight . '.');

        if ($width < 1000 || $height < 1000) {
            $this->terminalLog('IMAGE WARNING: resolusi rendah; foto lebih dekat dan pastikan teks struk memenuhi layar.');
        }
        if ($megapixels > 0 && $megapixels < 1.5) {
            $this->terminalLog('IMAGE WARNING: detail gambar kemungkinan kurang untuk membaca angka kecil.');
        }
        if (filesize($originalPath) < 100 * 1024) {
            $this->terminalLog('IMAGE WARNING: ukuran file sangat kecil; kemungkinan foto terkompresi atau buram.');
        }
    }

    private function logQualityRecommendations($text, $tesseractConfidence, array $data, $score)
    {
        $missing = array_keys(array_filter($data, static fn ($value) => $value === ''));
        $recommendations = [];

        if ($tesseractConfidence === null) {
            $recommendations[] = 'confidence tidak tersedia; periksa instalasi Tesseract dan output TSV';
        } elseif ($tesseractConfidence < 60) {
            $recommendations[] = 'teks kurang jelas/buram atau kontras rendah';
        } elseif ($tesseractConfidence < 80) {
            $recommendations[] = 'kualitas teks sedang; foto lebih dekat, sejajar, dan gunakan pencahayaan merata';
        }
        if (strlen(trim($text)) < 30) {
            $recommendations[] = 'hasil teks terlalu pendek; sebagian struk mungkin terpotong atau tidak terlihat';
        }
        if ($missing) {
            $recommendations[] = 'field belum terbaca: ' . implode(', ', $missing);
        }
        if ($score < 70) {
            $recommendations[] = 'foto ulang dengan kamera tegak lurus; hindari kemiringan, bayangan, pantulan, dan lipatan struk';
        }

        $this->terminalLog($recommendations
            ? 'OCR QUALITY RECOMMENDATIONS: ' . implode(' | ', $recommendations)
            : 'OCR QUALITY RECOMMENDATIONS: tidak ada masalah utama terdeteksi.');
    }

    /**
     * Jalankan Tesseract OCR dengan opsi bahasa adaptif
     */
    private function runTesseractOCR($imagePath) {
        $executable = env('TESSERACT_PATH');
        $candidates = array_filter([
            $executable,
            'C:\\Program Files\\Tesseract-OCR\\tesseract.exe',
            'C:\\Program Files (x86)\\Tesseract-OCR\\tesseract.exe',
            'tesseract',
        ]);

        foreach ($candidates as $candidate) {
            if ($candidate !== 'tesseract' && !is_file($candidate)) {
                continue;
            }

            $bestOutput = '';
            foreach (['6', '11', '4'] as $psm) {
                $process = new Process([
                    $candidate, $imagePath, 'stdout',
                    '-l', env('TESSERACT_LANG', 'eng'),
                    '--psm', $psm,
                    '-c', 'preserve_interword_spaces=1',
                ]);
                $process->setTimeout(60);
                $process->run();

                $this->terminalLog('TESSERACT PSM ' . $psm . ': exit=' . $process->getExitCode() . ', chars=' . strlen($process->getOutput()) . ', error=' . trim($process->getErrorOutput()));

                if ($process->isSuccessful() && strlen(trim($process->getOutput())) > strlen(trim($bestOutput))) {
                    $bestOutput = $process->getOutput();
                }
            }

            if (trim($bestOutput) !== '') {
                return $bestOutput;
            }
        }

        throw new \RuntimeException(
            'Tesseract tidak ditemukan atau gagal dijalankan. Install Tesseract OCR, lalu isi TESSERACT_PATH di file .env.'
        );
    }

    /**
     * Estimasi confidence berdasarkan bukti OCR, bukan sekadar field terisi.
     * Nilai ini bukan jaminan kebenaran; hasil yang meragukan tidak dipaksa 100%.
     */
    private function calculateConfidence($text, $tesseractConfidence = null, array $data = []) {
        $text = trim($text);
        if (strlen($text) < 5) return ['score' => 0, 'components' => []];

        if ($tesseractConfidence === null) {
            return ['score' => 0, 'components' => ['tesseract_word_confidence' => null]];
        }

        $words = preg_match_all('/\S+/', $text);
        $recognizedFields = count(array_filter($data, static fn ($value) => $value !== ''));
        $fieldScore = ($recognizedFields / 3) * 100;
        $lengthScore = min(100, ($words / 30) * 100);
        $score = round(min(100, max(0, ((float) $tesseractConfidence * 0.7) + ($fieldScore * 0.2) + ($lengthScore * 0.1))), 2);

        return [
            'score' => $score,
            'components' => [
                'tesseract_word_confidence' => round((float) $tesseractConfidence, 2),
                'recognized_fields' => $recognizedFields . '/3',
                'recognized_fields_score' => round($fieldScore, 2),
                'text_word_count' => $words,
                'text_length_score' => round($lengthScore, 2),
                'formula' => '70% Tesseract word confidence + 20% field completeness + 10% text length',
            ],
        ];
    }

    /**
     * Ambil confidence rata-rata kata dari Tesseract TSV.
     * Nilai -1 diabaikan karena berarti baris tersebut bukan hasil kata.
     */
    private function getTesseractConfidence($imagePath) {
        $executable = env('TESSERACT_PATH');
        $candidates = array_filter([
            $executable,
            'C:\\Program Files\\Tesseract-OCR\\tesseract.exe',
            'C:\\Program Files (x86)\\Tesseract-OCR\\tesseract.exe',
            'tesseract',
        ]);

        foreach ($candidates as $candidate) {
            if ($candidate !== 'tesseract' && !is_file($candidate)) continue;

            $process = new Process([
                $candidate, $imagePath, 'stdout', '--psm', '6', 'tsv',
                '-l', env('TESSERACT_LANG', 'eng'),
            ]);
            $process->run();
            if (!$process->isSuccessful()) continue;

            $confidences = [];
            foreach (explode("\n", $process->getOutput()) as $line) {
                $columns = explode("\t", $line);
                $confidence = $columns[10] ?? null;
                if ($confidence !== null && is_numeric($confidence) && (float) $confidence >= 0) {
                    $confidences[] = (float) $confidence;
                }
            }

            $average = $confidences ? array_sum($confidences) / count($confidences) : 0;
            $this->terminalLog('TESSERACT CONFIDENCE DETAIL: valid_words=' . count($confidences) . ', average=' . round($average, 2) . '%, min=' . ($confidences ? round(min($confidences), 2) : 0) . '%, max=' . ($confidences ? round(max($confidences), 2) : 0) . '%.');
            return $average;
        }

        return null;
    }

    private function getQualityStatus($score) {
        if ($score >= 85) return 'Sangat Jelas';
        if ($score >= 70) return 'Cukup (Bagus)';
        return 'Butuh Verifikasi Manual';
    }

    /**
     * Ekstraksi Data Otomatis untuk Auto-Fill (Produk, Volume, Harga)
     */
    private function extractData($rawOutput) {
        $lines = explode("\n", $rawOutput);
        $data = [
            'nama_produk' => '', 
            'volume_liter' => '', 
            'total_harga' => ''
        ];

        $fullText = strtoupper($rawOutput);

        // ==========================================================
        // 1. AUTO-FILL PRODUK (BBM)
        // ==========================================================
        $productPatterns = [
            'Pertalite' => ['/P[E3]RTA[L1I]ITE/i', '/P[-_]?TALITE/i', '/PERTALIT/i'],
            'Pertamax Turbo' => ['/PERTAMAX\s*TURBO/i', '/P[-_]?TURBO/i', '/TURBO/i'],
            'Pertamax Green' => ['/PERTAMAX\s*GREEN/i'],
            'Pertamax' => ['/P[E3]RTAMAX/i', '/P[-_]?MAX/i', '/PRTMAX/i'],
            'Dexlite' => ['/D[E3]X[L1I]ITE/i', '/DEXLIT/i'],
            'Pertamina Dex' => ['/PERTAMINA\s*DEX/i', '/DEX\s*PERTAMINA/i'],
            'Solar' => ['/B[I1]OSOLAR/i', '/BIOSOLAR/i', '/SOLAR/i'],
            'Shell V-Power' => ['/SHELL\s*V[-_]?POWER/i', '/V[-_]?POWER/i'],
            'Shell Super' => ['/SHELL\s*SUPER/i'],
            'BP 92' => ['/BP\s*92/i', '/BP\s*ULTIMATE/i', '/BP\s*95/i'],
        ];

        foreach ($productPatterns as $productName => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $fullText)) {
                    $data['nama_produk'] = $productName;
                    break 2;
                }
            }
        }

        if (empty($data['nama_produk'])) {
            if (preg_match('/(PERTALITE|PERTAMAX|SOLAR|DEX|TURBO|DEXLITE|PREMIUM|SHELL|BP)/i', $fullText, $matches)) {
                $matched = strtoupper($matches[1]);
                if (str_contains($matched, 'TURBO')) $data['nama_produk'] = 'Pertamax Turbo';
                elseif (str_contains($matched, 'DEXLITE')) $data['nama_produk'] = 'Dexlite';
                elseif (str_contains($matched, 'DEX')) $data['nama_produk'] = 'Pertamina Dex';
                elseif (str_contains($matched, 'SOLAR')) $data['nama_produk'] = 'Solar';
                elseif (str_contains($matched, 'PERTAMAX')) $data['nama_produk'] = 'Pertamax';
                elseif (str_contains($matched, 'PERTALITE')) $data['nama_produk'] = 'Pertalite';
                else $data['nama_produk'] = ucfirst(strtolower($matched));
            }
        }

        // ==========================================================
        // 2. AUTO-FILL VOLUME (LITER)
        // ==========================================================
        foreach ($lines as $line) {
            $trimmedLine = trim($line);
            // Prioritaskan baris Volume/Liter agar angka pada baris harga tidak terbaca sebagai liter.
            if (preg_match('/(?:VOLUME|VO\s*LUME|LITER|LIT|VOL|QTY)\s*(?:\(L\))?\s*[:.]?\s*([0-9OosS,.]+)\s*(?:L|LTR|LITER)?\b/i', $trimmedLine, $matches)) {
                $floatVol = $this->parseReceiptNumber($matches[1], true);
                if ($floatVol >= 0.5 && $floatVol <= 500) {
                    $data['volume_liter'] = rtrim(rtrim(number_format($floatVol, 2, '.', ''), '0'), '.');
                    break;
                }
            } elseif (preg_match('/([0-9OosS,.]{2,8})\s*(?:L|LTR|LITER)\b/i', $trimmedLine, $matches)) {
                $floatVol = $this->parseReceiptNumber($matches[1], true);
                if ($floatVol >= 0.5 && $floatVol <= 500) {
                    $data['volume_liter'] = rtrim(rtrim(number_format($floatVol, 2, '.', ''), '0'), '.');
                    break;
                }
            }
        }

        // Fallback volume: beberapa struk tidak mencetak label VOLUME/LITER,
        // tetapi tetap mencetak angka dengan satuan L atau LTR.
        if (empty($data['volume_liter']) && preg_match_all('/\b([0-9OosS,.]{1,8})\s*(?:L|LTR|LITER)\b/i', $fullText, $volumeMatches)) {
            foreach ($volumeMatches[1] as $volumeCandidate) {
                $floatVol = $this->parseReceiptNumber($volumeCandidate, true);
                if ($floatVol >= 0.5 && $floatVol <= 500) {
                    $data['volume_liter'] = rtrim(rtrim(number_format($floatVol, 2, '.', ''), '0'), '.');
                    break;
                }
            }
        }

        // ==========================================================
        // 3. AUTO-FILL TOTAL HARGA (RP)
        // ==========================================================
        foreach ($lines as $line) {
            $trimmedLine = trim($line);
            // Jangan mengambil Harga/Liter; hanya ambil baris Total/Bayar/Grand Total.
            if (preg_match('/(?:TOTAL\s*BAYAR|HARGA\s*TOTAL|GRAND\s*TOTAL|TOTAL|BAYAR)\b.*?(?:RP\.?\s*)?([0-9OosS.,]{4,})/i', $trimmedLine, $matches)) {
                $numPrice = $this->parseReceiptNumber($matches[1]);
                if ($numPrice >= 5000 && $numPrice <= 10000000) {
                    $data['total_harga'] = (string) intval($numPrice);
                    break;
                }
            }
        }

        // Fallback pencarian harga jika belum ketemu
        if (empty($data['total_harga'])) {
            if (preg_match_all('/(?:RP\.?|TOTAL)?\s*([\d]{1,3}(?:[.,]\d{3})+)/i', $fullText, $matchesAll)) {
                foreach ($matchesAll[1] as $priceCandidate) {
                    $candidateClean = preg_replace('/[,.]00$/', '', $priceCandidate);
                    $candidateClean = preg_replace('/[^0-9]/', '', $candidateClean);
                    $val = intval($candidateClean);
                    if ($val >= 5000 && $val <= 10000000) {
                        $data['total_harga'] = (string) $val;
                        break;
                    }
                }
            }
        }

        return $data;
    }

    private function parseReceiptNumber($value, $decimal = false) {
        $value = str_replace(['O', 'o', 'S', 's'], ['0', '0', '5', '5'], trim($value));
        $value = preg_replace('/[^0-9,.]/', '', $value);
        if ($value === '') return 0;

        // Format Indonesia: 100.000,00 -> 100000; 12,50 -> 12.5.
        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = preg_replace('/[,.]00$/', '', $value);
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (substr_count($value, '.') > 1) {
            $value = str_replace('.', '', $value);
        } elseif (substr_count($value, ',') > 1) {
            $value = str_replace(',', '', $value);
        } elseif (str_contains($value, ',') || str_contains($value, '.')) {
            $separator = str_contains($value, ',') ? ',' : '.';
            [$whole, $fraction] = array_pad(explode($separator, $value, 2), 2, '');
            $value = (!$decimal && strlen($fraction) === 3) ? $whole . $fraction : str_replace(',', '.', $value);
        }

        return (float) $value;
    }
}