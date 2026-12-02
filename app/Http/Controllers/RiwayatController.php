<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'desc');
        $search = $request->get('search');

        // Match direct ownership and legacy rows through their operational
        // record, which already belongs to the logged-in user.
        $query = Riwayat::where(function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('user_id')
                            ->whereHas('operasional', function ($operasional) {
                                $operasional->where('user_id', auth()->id());
                            });
                    });
            })
            ->with(['operasional.kendaraan'])
            ->orderBy('created_at', $sort);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('jenis_bbm', 'like', "%{$search}%")
                    ->orWhere('jumlah_liter', 'like', "%{$search}%")
                    ->orWhere('harga_total', 'like', "%{$search}%");
            });
        }

        $riwayats = $query->paginate($request->get('per_page', 10));

        // pastikan key tidak duplikat
        $riwayats->getCollection()->transform(function ($riwayat) {
            $riwayat->file_url = $this->fileUrl($riwayat->file_struk);
            return $riwayat;
        });

        return response()->json($riwayats);
    }

    public function show(Riwayat $riwayat)
    {
        abort_unless(
            $riwayat->user_id === auth()->id() ||
            ($riwayat->user_id === null && $riwayat->operasional?->user_id === auth()->id()),
            404
        );

        $riwayat->load(['operasional.kendaraan']);
        $riwayat->file_url = $this->fileUrl($riwayat->file_struk);

        return response()->json($riwayat);
    }

    /**
     * Serve receipt files even when public/storage is a normal directory
     * instead of the symbolic link expected by Laravel.
     */
    public function receipt(string $path)
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        abort_if($path === '' || str_contains($path, '..') || !Storage::disk('public')->exists($path), 404);

        return response()->file(Storage::disk('public')->path($path));
    }


    public function store(Request $request)
    {
        // Accept both raw numbers (30000) and Indonesian formatted values (30.000).
        $request->merge([
            'harga_perliter' => $this->normalizeMoney($request->input('harga_perliter')),
            'harga_total' => $this->normalizeMoney($request->input('harga_total')),
        ]);

        $validated = $request->validate([
            // File size is measured in kilobytes; allow receipts up to 10 MB.
            'file_struk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'jenis_bbm' => 'required|in:premium,pertalite,pertamax',
            'jumlah_liter' => 'required|numeric|min:1',
            'harga_perliter' => 'required|numeric|min:0',
            'harga_total' => 'required|numeric|min:0',
            'operasional_id' => 'required|integer|exists:operasionals,id',
        ]);

        
        // Simpan file struk
        $path = $request->file('file_struk')->store('struks', 'public');
        $hargaPerliter = (float) $validated['harga_perliter'];
        $hargaTotal = (float) $validated['harga_total'];
        $jumlahLiter = (float) $validated['jumlah_liter'];

        // Use the total and volume as the source of truth. This also protects
        // the decimal unit price from malformed OCR/client formatting.
        if ($jumlahLiter > 0 && $hargaTotal > 0) {
            $hargaPerliter = round($hargaTotal / $jumlahLiter, 2);
        }

        $riwayat = Riwayat::create([
            ...$validated,
            'user_id' => auth()->id(),
            'file_struk' => $path,
            'jenis_bbm' => $request->jenis_bbm,
            'jumlah_liter' => $request->jumlah_liter,
            'harga_perliter' => $hargaPerliter,
            'harga_total' => $hargaTotal,
            'operasional_id' => $validated['operasional_id'] ?? null,
        ]);

        return response()->json([
            'message' => 'Riwayat pengisian BBM berhasil ditambahkan',
            'riwayat' => $riwayat,
        ]);
        
    }

    private function normalizeMoney(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = preg_replace('/[^0-9,.-]/', '', (string) $value);
        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (substr_count($value, '.') > 1) {
            $value = str_replace('.', '', $value);
        } elseif (str_contains($value, '.') && strlen(substr($value, strrpos($value, '.') + 1)) === 3) {
            $value = str_replace('.', '', $value);
        } elseif (str_contains($value, ',')) {
            $value = str_replace(',', '.', $value);
        }

        return is_numeric($value) ? $value : null;
    }

    /**
     * Build a browser-accessible URL for both new and legacy stored paths.
     */
    private function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        // Older records may already contain the public/storage prefix.
        $path = preg_replace('#^(?:/)?storage/#', '', $path);

        return route('receipts.file', ['path' => ltrim($path, '/')]);
    }
}
