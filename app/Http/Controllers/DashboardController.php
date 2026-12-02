<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStats()
    {
        $userId = auth()->id(); // Mengambil ID Ardi atau user yang sedang login

        // Include legacy receipts through the user's operational record.
        $userRiwayats = Riwayat::where(function ($query) use ($userId) {
            $query->where('user_id', $userId)
                ->orWhere(function ($legacy) use ($userId) {
                    $legacy->whereNull('user_id')
                        ->whereHas('operasional', function ($operasional) use ($userId) {
                            $operasional->where('user_id', $userId);
                        });
                });
        });

        $totalPengisian = (clone $userRiwayats)->sum('harga_total');

        // Mengambil jenis BBM yang paling sering digunakan
        $bbmFavorit = (clone $userRiwayats)
            ->select('jenis_bbm')
            ->selectRaw('count(*) as total')
            ->groupBy('jenis_bbm')
            ->orderByDesc('total')
            ->first();

        return response()->json([
            'success' => true,
            'total_pengisian' => (int) $totalPengisian,
            'bbm_rata_rata' => $bbmFavorit ? ucfirst($bbmFavorit->jenis_bbm) : '-',
        ]);
    }
}