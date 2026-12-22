@extends('layouts.app')

@section('title', 'Masuk — Pengajuan TA')

@section('content')
<div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-slate-100 px-4 py-10 sm:px-6">
    <main class="w-full max-w-md">
        {{-- Brand / Header --}}
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl text-white shadow-sm">
                <img src="{{ asset('assets/icon.webp') }}" alt="Logo">
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sistim Pengajuan Judul TA</h1>
            <p class="mt-1 text-sm text-slate-600">Masuk sebagai mahasiswa atau dosen untuk melanjutkan.</p>
        </div>

        {{-- Login Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @if (session('status'))
                <div
                    role="status"
                    aria-live="polite"
                    class="mb-5 flex items-start gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-sm text-emerald-800"
                >
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
            <div
                role="alert"
                aria-live="assertive"
                class="mb-5 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-3 text-sm text-red-800">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" data-login-form>
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Email <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        spellcheck="false"
                        enterkeyhint="next"
                        placeholder="nama@kampus.ac.id"
                        required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="block min-h-12 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-600 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600 @error('email') border-red-500 @enderror">
                    @error('email')
                    <p id="email-error" class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Password <span class="text-red-600" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            placeholder="Masukkan password"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="block min-h-12 w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-3.5 pr-12 text-base text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-600 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600 @error('password') border-red-500 @enderror">
                        <button
                            id="toggle-password"
                            type="button"
                            aria-pressed="false"
                            aria-label="Tampilkan password"
                            aria-controls="password"
                            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-lg text-slate-500 transition hover:text-slate-800 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-600">
                            <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                <path d="m2 2 20 20" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p id="password-error" class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2.5">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 accent-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <label for="remember" class="select-none text-sm text-slate-700">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    data-submit-btn
                    class="flex min-h-12 w-full cursor-pointer items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-base font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:cursor-not-allowed disabled:opacity-70">
                    Masuk
                </button>
            </form>
        </div>

        <!-- {{-- Demo Accounts --}}
        <section aria-label="Akun uji coba" class="mt-5 rounded-xl border border-slate-200/80 bg-white/70 p-4 text-xs text-slate-600">
            <p class="mb-2 font-semibold text-slate-700">Akun demo untuk pengujian</p>
            <div class="grid gap-2 sm:grid-cols-2">
                <div class="rounded-lg bg-indigo-50/70 px-3 py-2">
                    <p class="font-medium text-indigo-900">Mahasiswa</p>
                    <p class="mt-0.5 break-all font-mono text-[11px] text-slate-700">mahasiswa@kampus.ac.id</p>
                    <p class="font-mono text-[11px] text-slate-500">password: password</p>
                </div>
                <div class="rounded-lg bg-teal-50/70 px-3 py-2">
                    <p class="font-medium text-teal-900">Dosen</p>
                    <p class="mt-0.5 break-all font-mono text-[11px] text-slate-700">dosen@kampus.ac.id</p>
                    <p class="font-mono text-[11px] text-slate-500">password: password</p>
                </div>
            </div>
        </section> -->
    </main>
</div>
@endsection