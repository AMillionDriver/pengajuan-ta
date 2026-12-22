<?php

namespace App\Http\Controllers;

use App\Models\PengajuanTa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanTaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isDosen()) {
            $all = PengajuanTa::with('user')
                ->latest('submitted_at')
                ->latest('id')
                ->get();

            $filter = $request->string('filter')->toString();

            $pengajuans = match ($filter) {
                'belum_dibaca' => $all->where('is_read', false)->values(),
                PengajuanTa::STATUS_MENUNGGU,
                PengajuanTa::STATUS_DISETUJUI,
                PengajuanTa::STATUS_REVISI,
                PengajuanTa::STATUS_DITOLAK => $all->where('status', $filter)->values(),
                default => $all,
            };

            $stats = [
                'total' => $all->count(),
                'belum_dibaca' => $all->where('is_read', false)->count(),
                'menunggu' => $all->where('status', PengajuanTa::STATUS_MENUNGGU)->count(),
                'disetujui' => $all->where('status', PengajuanTa::STATUS_DISETUJUI)->count(),
            ];

            return view('dashboard', [
                'pengajuans' => $pengajuans,
                'stats' => $stats,
                'activeFilter' => $filter,
            ]);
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

    public function show(Request $request, PengajuanTa $pengajuanTa): View
    {
        abort_unless($request->user()->isDosen(), 403);

        $justMarkedAsRead = false;

        if (! $pengajuanTa->is_read) {
            $pengajuanTa->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
            $justMarkedAsRead = true;
        }

        $pengajuanTa->load('user');

        return view('dosen.show', [
            'pengajuan' => $pengajuanTa,
            'justMarkedAsRead' => $justMarkedAsRead,
        ]);
    }

    public function updateStatus(Request $request, PengajuanTa $pengajuanTa): RedirectResponse
    {
        abort_unless($request->user()->isDosen(), 403);

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    PengajuanTa::STATUS_MENUNGGU,
                    PengajuanTa::STATUS_DISETUJUI,
                    PengajuanTa::STATUS_REVISI,
                    PengajuanTa::STATUS_DITOLAK,
                ]),
            ],
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status pengajuan wajib dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'catatan_dosen.max' => 'Catatan dosen maksimal 1000 karakter.',
        ]);

        $pengajuanTa->update([
            'status' => $validated['status'],
            'catatan_dosen' => isset($validated['catatan_dosen']) && trim($validated['catatan_dosen']) !== ''
                ? trim($validated['catatan_dosen'])
                : null,
            'is_read' => true,
            'read_at' => $pengajuanTa->read_at ?? now(),
        ]);

        return redirect()
            ->route('dosen.pengajuan.show', $pengajuanTa)
            ->with('success', 'Status pengajuan berhasil diperbarui menjadi "' . $pengajuanTa->statusLabel() . '".');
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
