@extends('layouts.app')

@section('title', 'Detail Pengajuan TA — Dosen')

@section('content')
<div class="min-h-screen bg-slate-50">
    {{-- Top Navbar --}}
    <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-xs">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                        <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                    </svg>
                </div>
                <span class="text-sm font-bold text-slate-900 sm:text-base">Pengajuan TA</span>
            </a>

            <div class="flex items-center gap-3">
                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-800 ring-1 ring-teal-200">
                    Dosen
                </span>
                <form method="POST" action="{{ route('logout') }}" data-logout-form>
                    @csrf
                    <button
                        type="submit"
                        data-logout-btn
                        class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <a
            href="{{ route('dashboard') }}"
            class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-700 transition hover:text-indigo-900"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Pengajuan
        </a>

        @if (session('success'))
            <div
                role="status"
                aria-live="polite"
                class="mb-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900"
            >
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($justMarkedAsRead)
            <div
                role="status"
                aria-live="polite"
                class="mb-5 flex items-start gap-2.5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-900"
            >
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                </svg>
                <span>Pengajuan ini otomatis ditandai <strong>Sudah dibaca</strong> dan langsung terlihat oleh mahasiswa.</span>
            </div>
        @endif

        {{-- Detail Card --}}
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $pengajuan->statusBadgeClasses() }}">
                        {{ $pengajuan->statusLabel() }}
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-800 ring-1 ring-teal-200">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                        </svg>
                        Sudah dibaca{{ $pengajuan->read_at ? ' · ' . $pengajuan->read_at->translatedFormat('d M Y, H:i') : '' }}
                    </span>
                </div>

                <time datetime="{{ $pengajuan->submitted_at->toIso8601String() }}" class="text-xs text-slate-500">
                    Diajukan {{ $pengajuan->submitted_at->translatedFormat('d M Y, H:i') }}
                </time>
            </div>

            <h1 class="mt-4 text-xl font-bold leading-snug text-slate-900 sm:text-2xl">
                {{ $pengajuan->judul }}
            </h1>

            <div class="mt-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                <p class="text-xs font-medium text-slate-500">Pengaju (Mahasiswa)</p>
                <p class="mt-0.5 font-semibold text-slate-900">{{ $pengajuan->user->name }}</p>
                <p class="text-xs text-slate-600">{{ $pengajuan->user->email }}</p>
            </div>

            <div class="mt-5">
                <h2 class="text-sm font-semibold text-slate-800">Deskripsi Singkat</h2>
                @if ($pengajuan->deskripsi)
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                        {{ $pengajuan->deskripsi }}
                    </p>
                @else
                    <p class="mt-1.5 text-sm italic text-slate-500">Mahasiswa tidak menambahkan deskripsi tambahan.</p>
                @endif
            </div>
        </article>

        {{-- Update Status Form --}}
        <section aria-labelledby="update-status-heading" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <h2 id="update-status-heading" class="text-base font-bold text-slate-900">
                Perbarui Status Pengajuan
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Perubahan status dan catatan akan langsung tampil pada dashboard dosen dan mahasiswa.
            </p>

            <form method="POST" action="{{ route('dosen.pengajuan.update', $pengajuan) }}" class="mt-5 space-y-5" data-pengajuan-form>
                @csrf
                @method('PATCH')

                <fieldset>
                    <legend class="mb-2 block text-sm font-medium text-slate-700">
                        Pilih Status <span class="text-red-600" aria-hidden="true">*</span>
                    </legend>
                    @php
                        $statuses = [
                            'menunggu' => ['label' => 'Menunggu', 'desc' => 'Belum diputuskan'],
                            'disetujui' => ['label' => 'Disetujui', 'desc' => 'Judul diterima'],
                            'revisi' => ['label' => 'Revisi', 'desc' => 'Perlu perbaikan judul'],
                            'ditolak' => ['label' => 'Ditolak', 'desc' => 'Ajukan judul lain'],
                        ];
                        $selectedStatus = old('status', $pengajuan->status);
                    @endphp
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach ($statuses as $value => $meta)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 hover:bg-slate-50">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $value }}"
                                    {{ $selectedStatus === $value ? 'checked' : '' }}
                                    class="mt-0.5 h-4 w-4 accent-indigo-600"
                                    required
                                >
                                <span>
                                    <span class="block text-sm font-semibold text-slate-900">{{ $meta['label'] }}</span>
                                    <span class="block text-xs text-slate-500">{{ $meta['desc'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label for="catatan_dosen" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Catatan Dosen <span class="text-xs font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea
                        id="catatan_dosen"
                        name="catatan_dosen"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tuliskan arahan, alasan revisi, atau catatan untuk mahasiswa..."
                        class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-600 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600"
                    >{{ old('catatan_dosen', $pengajuan->catatan_dosen) }}</textarea>
                    @error('catatan_dosen')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        data-submit-btn
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        Simpan Perubahan
                    </button>
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Lihat Pengajuan Lain
                    </a>
                </div>
            </form>
        </section>
    </main>
</div>
@endsection
