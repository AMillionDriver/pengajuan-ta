<?php

namespace App\Http\Controllers;

use App\Models\PengajuanTa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanTaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isDosen()) {
            return view('dashboard');
        }

        $pengajuans = $user->pengajuanTas()
            ->latest('submitted_at')
            ->latest('id')
            ->get();

        $stats = [
            'total' => $pengajuans->count(),
            'menunggu' => $pengajuans->where('status', PengajuanTa::STATUS_MENUNGGU)->count(),
            'disetujui' => $pengajuans->where('status', PengajuanTa::STATUS_DISETUJUI)->count(),
            'dibaca' => $pengajuans->where('is_read', true)->count(),
        ];

        return view('dashboard', [
            'pengajuans' => $pengajuans,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isMahasiswa(), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:10', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'judul.required' => 'Judul Tugas Akhir wajib diisi.',
            'judul.min' => 'Judul Tugas Akhir minimal 10 karakter.',
            'judul.max' => 'Judul Tugas Akhir maksimal 255 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $request->user()->pengajuanTas()->create([
            'judul' => trim($validated['judul']),
            'deskripsi' => isset($validated['deskripsi']) && trim($validated['deskripsi']) !== ''
                ? trim($validated['deskripsi'])
                : null,
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan judul TA berhasil dikirim.');
    }

    public function destroy(Request $request, PengajuanTa $pengajuanTa): RedirectResponse
    {
        abort_unless($request->user()->isMahasiswa() && $pengajuanTa->user_id === $request->user()->id, 403);

        if (! $pengajuanTa->canBeDeleted()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Batas waktu hapus (5 menit) sudah lewat. Pengajuan tidak dapat dihapus.');
        }

        $pengajuanTa->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan judul TA berhasil dihapus.');
    }
}
