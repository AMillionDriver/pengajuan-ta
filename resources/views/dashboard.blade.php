@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa — Pengajuan TA')

@section('content')
<div class="min-h-screen bg-slate-50">
    {{-- Top Navbar --}}
    <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-xs">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                        <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold text-slate-900 sm:text-base">Pengajuan TA</span>
                    <span class="hidden text-xs text-slate-500 sm:block">Portal Tugas Akhir</span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                @if (auth()->user()->isDosen())
                    <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-800 ring-1 ring-teal-200">
                        Dosen
                    </span>
                @else
                    <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-800 ring-1 ring-indigo-200">
                        Mahasiswa
                    </span>
                @endif

                <form method="POST" action="{{ route('logout') }}" data-logout-form>
                    @csrf
                    <button
                        type="submit"
                        data-logout-btn
                        class="inline-flex min-h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        @if (auth()->user()->isDosen())
            {{-- Dosen Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Dosen</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Halo, <span class="font-medium text-slate-800">{{ auth()->user()->name }}</span>. Tinjau daftar pengajuan judul TA dari mahasiswa, buka detail untuk menandai sudah dibaca, dan perbarui statusnya.
                </p>
            </div>

            {{-- Stats Summary Dosen --}}
            <section aria-label="Ringkasan pengajuan dosen" class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Total Pengajuan</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-amber-200/80 bg-amber-50/60 p-4 shadow-xs">
                    <p class="text-xs font-medium text-amber-800">Belum Dibaca</p>
                    <p class="mt-1 text-2xl font-bold text-amber-950">{{ $stats['belum_dibaca'] }}</p>
                </div>
                <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/50 p-4 shadow-xs">
                    <p class="text-xs font-medium text-indigo-700">Menunggu Review</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-900">{{ $stats['menunggu'] }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-4 shadow-xs">
                    <p class="text-xs font-medium text-emerald-700">Disetujui</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $stats['disetujui'] }}</p>
                </div>
            </section>

            {{-- Filter Tabs --}}
            @php
                $filters = [
                    '' => 'Semua',
                    'belum_dibaca' => 'Belum Dibaca',
                    'menunggu' => 'Menunggu',
                    'disetujui' => 'Disetujui',
                    'revisi' => 'Revisi',
                    'ditolak' => 'Ditolak',
                ];
            @endphp
            <nav aria-label="Filter pengajuan" class="mb-4 flex flex-wrap gap-2">
                @foreach ($filters as $value => $label)
                    @php
                        $isActive = ($activeFilter ?? '') === $value;
                    @endphp
                    <a
                        href="{{ $value === '' ? route('dashboard') : route('dashboard', ['filter' => $value]) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $isActive ? 'bg-indigo-600 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            {{-- Daftar Pengajuan Mahasiswa --}}
            <section aria-labelledby="dosen-list-heading" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 id="dosen-list-heading" class="text-base font-bold text-slate-900">
                        Daftar Pengajuan Mahasiswa
                    </h2>
                    <span class="text-xs font-medium text-slate-500">
                        {{ $pengajuans->count() }} judul ditampilkan
                    </span>
                </div>

                @if ($pengajuans->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-6 py-10 text-center">
                        <p class="text-sm font-medium text-slate-700">Tidak ada pengajuan untuk filter ini</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Pengajuan baru dari mahasiswa akan otomatis muncul di sini.
                        </p>
                    </div>
                @else
                    <ul class="space-y-3">
                        @foreach ($pengajuans as $pengajuan)
                            <li class="rounded-xl border p-4 transition hover:border-indigo-300 {{ $pengajuan->is_read ? 'border-slate-200 bg-white' : 'border-indigo-200 bg-indigo-50/30' }}">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $pengajuan->statusBadgeClasses() }}">
                                            {{ $pengajuan->statusLabel() }}
                                        </span>

                                        @if ($pengajuan->is_read)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-800 ring-1 ring-teal-200">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                                </svg>
                                                Sudah dibaca
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-300">
                                                Baru / Belum dibaca
                                            </span>
                                        @endif
                                    </div>

                                    <time datetime="{{ $pengajuan->submitted_at->toIso8601String() }}" class="text-xs text-slate-500">
                                        {{ $pengajuan->submitted_at->translatedFormat('d M Y, H:i') }}
                                    </time>
                                </div>

                                <div class="mt-2.5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold leading-snug text-slate-900 sm:text-base">
                                            {{ $pengajuan->judul }}
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-600">
                                            Mahasiswa: <span class="font-medium text-slate-800">{{ $pengajuan->user->name }}</span>
                                            <span class="text-slate-400">({{ $pengajuan->user->email }})</span>
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('dosen.pengajuan.show', $pengajuan) }}"
                                        class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                    >
                                        <span>Buka Detail</span>
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @else
            {{-- Flash Messages --}}
            @if (session('success'))
                <div
                    role="status"
                    aria-live="polite"
                    class="mb-6 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900"
                >
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    role="alert"
                    aria-live="assertive"
                    class="mb-6 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900"
                >
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Greeting --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Mahasiswa</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Halo, <span class="font-medium text-slate-800">{{ auth()->user()->name }}</span>. Ajukan judul Tugas Akhir Anda dan pantau status pembacaan serta persetujuan dosen di sini.
                </p>
            </div>

            {{-- Stats Summary --}}
            <section aria-label="Ringkasan pengajuan" class="mb-8 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Total Pengajuan</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/50 p-4 shadow-xs">
                    <p class="text-xs font-medium text-indigo-700">Menunggu</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-900">{{ $stats['menunggu'] }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-4 shadow-xs">
                    <p class="text-xs font-medium text-emerald-700">Disetujui</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $stats['disetujui'] }}</p>
                </div>
                <div class="rounded-xl border border-teal-200/80 bg-teal-50/50 p-4 shadow-xs">
                    <p class="text-xs font-medium text-teal-700">Sudah Dibaca</p>
                    <p class="mt-1 text-2xl font-bold text-teal-900">{{ $stats['dibaca'] }}</p>
                </div>
            </section>

            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Form Pengajuan TA --}}
                <section aria-labelledby="form-pengajuan-heading" class="lg:col-span-5">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                        <h2 id="form-pengajuan-heading" class="text-base font-bold text-slate-900">
                            Ajukan Judul TA Baru
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Pengajuan dapat dihapus dalam 5 menit pertama setelah dikirim.
                        </p>

                        <form method="POST" action="{{ route('pengajuan.store') }}" class="mt-5 space-y-4" data-pengajuan-form>
                            @csrf

                            <div>
                                <label for="judul" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Judul Tugas Akhir <span class="text-red-600" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="judul"
                                    name="judul"
                                    type="text"
                                    value="{{ old('judul') }}"
                                    minlength="10"
                                    maxlength="255"
                                    placeholder="Contoh: Sistem Informasi Pengajuan TA Berbasis Web"
                                    required
                                    @error('judul') aria-invalid="true" aria-describedby="judul-error" @enderror
                                    class="block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-600 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600 @error('judul') border-red-500 @enderror"
                                >
                                @error('judul')
                                    <p id="judul-error" class="mt-1 text-xs text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Deskripsi Singkat <span class="text-xs font-normal text-slate-400">(opsional)</span>
                                </label>
                                <textarea
                                    id="deskripsi"
                                    name="deskripsi"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Jelaskan secara singkat latar belakang atau tujuan penelitian..."
                                    @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-600 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600 @error('deskripsi') border-red-500 @enderror"
                                >{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <p id="deskripsi-error" class="mt-1 text-xs text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                data-submit-btn
                                class="flex min-h-11 w-full cursor-pointer items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                Kirim Pengajuan
                            </button>
                        </form>
                    </div>
                </section>

                {{-- Daftar Pengajuan TA --}}
                <section aria-labelledby="daftar-pengajuan-heading" class="lg:col-span-7">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 id="daftar-pengajuan-heading" class="text-base font-bold text-slate-900">
                                Riwayat Pengajuan Anda
                            </h2>
                            <span class="text-xs font-medium text-slate-500">
                                {{ $pengajuans->count() }} judul
                            </span>
                        </div>

                        @if ($pengajuans->isEmpty())
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-6 py-10 text-center">
                                <svg class="mx-auto h-9 w-9 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="12" x2="12" y1="18" y2="12" />
                                    <line x1="9" x2="15" y1="15" y2="15" />
                                </svg>
                                <p class="mt-3 text-sm font-medium text-slate-700">Belum ada pengajuan judul TA</p>
                                <p class="mt-1 text-xs text-slate-500">Isi formulir di samping untuk mengirim judul pertama Anda.</p>
                            </div>
                        @else
                            <ul class="space-y-4">
                                @foreach ($pengajuans as $pengajuan)
                                    @php
                                        $canDelete = $pengajuan->canBeDeleted();
                                        $deadlineIso = $pengajuan->deleteDeadline()->toIso8601String();
                                    @endphp
                                    <li class="rounded-xl border border-slate-200 p-4 transition hover:border-slate-300">
                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $pengajuan->statusBadgeClasses() }}">
                                                    {{ $pengajuan->statusLabel() }}
                                                </span>

                                                @if ($pengajuan->is_read)
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-800 ring-1 ring-teal-200">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                                        </svg>
                                                        Sudah dibaca{{ $pengajuan->read_at ? ' · ' . $pengajuan->read_at->translatedFormat('d M, H:i') : '' }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200">
                                                        Belum dibaca
                                                    </span>
                                                @endif
                                            </div>

                                            <time datetime="{{ $pengajuan->submitted_at->toIso8601String() }}" class="text-xs text-slate-500">
                                                {{ $pengajuan->submitted_at->translatedFormat('d M Y, H:i') }}
                                            </time>
                                        </div>

                                        <h3 class="mt-2.5 text-sm font-semibold leading-snug text-slate-900 sm:text-base">
                                            {{ $pengajuan->judul }}
                                        </h3>

                                        @if ($pengajuan->deskripsi)
                                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                                {{ $pengajuan->deskripsi }}
                                            </p>
                                        @endif

                                        @if ($pengajuan->catatan_dosen)
                                            <div class="mt-3 rounded-lg border border-amber-200/80 bg-amber-50/70 px-3 py-2 text-xs text-amber-900">
                                                <p class="font-semibold">Catatan Dosen:</p>
                                                <p class="mt-0.5">{{ $pengajuan->catatan_dosen }}</p>
                                            </div>
                                        @endif

                                        {{-- Delete Action (5-minute window) --}}
                                        <div class="mt-3.5 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                                            @if ($canDelete)
                                                <p
                                                    class="text-xs font-medium text-indigo-700"
                                                    data-delete-countdown
                                                    data-deadline="{{ $deadlineIso }}"
                                                    data-expired-target="delete-wrap-{{ $pengajuan->id }}"
                                                >
                                                    Bisa dihapus dalam <span data-countdown-value>--:--</span>
                                                </p>
                                                <div id="delete-wrap-{{ $pengajuan->id }}">
                                                    <form
                                                        method="POST"
                                                        action="{{ route('pengajuan.destroy', $pengajuan) }}"
                                                        data-delete-form
                                                        data-judul="{{ $pengajuan->judul }}"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                                        >
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                <polyline points="3 6 5 6 21 6" />
                                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                                <path d="M10 11v6M14 11v6" />
                                                            </svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <p class="text-xs text-slate-500">
                                                    Batas waktu hapus (5 menit) sudah lewat.
                                                </p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>
        @endif
    </main>
</div>

{{-- Native Confirmation Dialog for Delete --}}
<dialog
    id="confirm-delete-dialog"
    aria-labelledby="confirm-delete-title"
    class="m-auto w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 text-slate-900 shadow-xl backdrop:bg-slate-900/40"
>
    <h2 id="confirm-delete-title" class="text-base font-bold text-slate-900">Hapus Pengajuan TA?</h2>
    <p class="mt-2 text-sm text-slate-600">
        Judul <span id="confirm-delete-judul" class="font-medium text-slate-800"></span> akan dihapus permanen dari database.
    </p>
    <div class="mt-5 flex items-center justify-end gap-2">
        <button
            type="button"
            id="confirm-delete-cancel"
            class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
        >
            Batal
        </button>
        <button
            type="button"
            id="confirm-delete-submit"
            class="cursor-pointer rounded-lg bg-red-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-red-700"
        >
            Ya, Hapus
        </button>
    </div>
</dialog>
@endsection
