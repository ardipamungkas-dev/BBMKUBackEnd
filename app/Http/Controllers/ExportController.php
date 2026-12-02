<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Operasional;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function export(Request $request, string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['kendaraans', 'operasionals', 'riwayats', 'users'], true), 404);

        $filename = $type . '-' . now()->format('Y-m-d-His') . '.csv';
        return response()->streamDownload(function () use ($type) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");

            if ($type === 'kendaraans') {
                fputcsv($output, ['Kode', 'Nama', 'Jenis', 'Merek', 'Seri/Model', 'Plat Nomor', 'Nomor Rangka', 'Tahun']);
                Kendaraan::cursor()->each(fn ($item) => fputcsv($output, [$item->kode_kendaraan, $item->nama_kendaraan, $item->jenis_kendaraan, $item->merek_kendaraan, $item->seri_model, $item->plat_nomor, $item->nomor_rangka, $item->tahun_perakitan]));
            } elseif ($type === 'operasionals') {
                fputcsv($output, ['User', 'Kendaraan', 'Tanggal', 'Tujuan', 'Jarak Tempuh']);
                Operasional::with(['user', 'kendaraan'])->cursor()->each(fn ($item) => fputcsv($output, [$item->user?->name, $item->kendaraan?->nama_kendaraan, $item->tanggal_operasional, $item->tujuan, $item->jarak_tempuh]));
            } elseif ($type === 'riwayats') {
                fputcsv($output, ['User', 'Jenis BBM', 'Jumlah Liter', 'Harga/Liter', 'Harga Total', 'Tanggal Upload', 'Operasional ID']);
                Riwayat::with('user')->cursor()->each(fn ($item) => fputcsv($output, [$item->user?->name, $item->jenis_bbm, $item->jumlah_liter, $item->harga_perliter, $item->harga_total, $item->tanggal_upload_struk, $item->operasional_id]));
            } else {
                fputcsv($output, ['Nama', 'Email', 'Alamat', 'Nomor HP', 'Jenis Kelamin', 'Role']);
                User::cursor()->each(fn ($item) => fputcsv($output, [$item->name, $item->email, $item->alamat, $item->nomor_hp, $item->jenis_kelamin, $item->role]));
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
