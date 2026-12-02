<?php

namespace App\Http\Controllers;

use App\Models\Operasional;
use Illuminate\Http\Request;

class OperasionalController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'required|integer|exists:kendaraans,id',
            'foto_kendaraan' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'foto_stnk' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'tanggal_operasional' => 'required|date',
            'tujuan' => 'nullable|string',
            'jarak_tempuh' => 'required|integer',
        ]);

        // Simpan foto ke storage
        $fotoKendaraanPath = $request->hasFile('foto_kendaraan')
            ? $request->file('foto_kendaraan')->store('uploads/foto_kendaraan', 'public')
            : null;
        $fotoStnkPath = $request->hasFile('foto_stnk')
            ? $request->file('foto_stnk')->store('uploads/foto_stnk', 'public')
            : null;

        // Simpan data operasional
        $operasional = Operasional::create([
            'user_id' => auth()->id(),
            'kendaraan_id' => $validated['kendaraan_id'],
            'foto_kendaraan' => $fotoKendaraanPath,
            'foto_stnk' => $fotoStnkPath,
            'tanggal_operasional' => $validated['tanggal_operasional'],
            'tujuan' => $validated['tujuan'] ?? null,
            'jarak_tempuh' => $validated['jarak_tempuh'],
        ]);

        return response()->json([
            'message' => 'Data operasional berhasil disimpan',
            'data' => $operasional,
        ], 201);
    }
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'desc'); // default desc
        $query = Operasional::with('kendaraan')->orderBy('created_at', $sort);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('kendaraan', function ($sub) use ($search) {
                    $sub->where('nama_kendaraan', 'like', "%{$search}%");
                })->orWhere('tujuan', 'like', "%{$search}%");
            });
        }

        $operasionals = $query->paginate($request->get('per_page', 10));

        return response()->json($operasionals);
    }


}