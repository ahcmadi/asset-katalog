@extends('layouts.app')

@section('title', 'Masuk - Katalog Peralatan Kantor')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10 bg-gradient-to-br from-slate-100 via-slate-50 to-indigo-50/60">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Peralatan Kantor</h1>
            <p class="mt-1 text-sm text-slate-600">Silakan masuk dengan akun Anda untuk melanjutkan.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            @if(session('success'))
                <div role="alert" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Login gagal</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@perusahaan.com"
                        class="block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 bg-white' }}"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 bg-white' }}"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <label for="remember" class="ml-2 block text-sm text-slate-600">Ingat saya</label>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Akun Uji</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    <button
                        type="button"
                        onclick="fillLogin('admin@katalog.test', 'password')"
                        class="text-left rounded-lg border border-slate-200 bg-slate-50 hover:bg-indigo-50 hover:border-indigo-200 p-2.5 transition cursor-pointer"
                    >
                        <span class="inline-flex items-center font-semibold text-indigo-700">Admin</span>
                        <span class="block text-slate-600 mt-0.5 truncate">admin@katalog.test</span>
                        <span class="block text-slate-400">password</span>
                    </button>
                    <button
                        type="button"
                        onclick="fillLogin('viewer@katalog.test', 'password')"
                        class="text-left rounded-lg border border-slate-200 bg-slate-50 hover:bg-amber-50 hover:border-amber-200 p-2.5 transition cursor-pointer"
                    >
                        <span class="inline-flex items-center font-semibold text-amber-800">Viewer</span>
                        <span class="block text-slate-600 mt-0.5 truncate">viewer@katalog.test</span>
                        <span class="block text-slate-400">password</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
