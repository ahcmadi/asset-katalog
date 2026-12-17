@extends('layouts.app')

@section('title', 'Tambah Peralatan - Katalog Peralatan Kantor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('equipments.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali ke Daftar Peralatan</span>
        </a>
        <h1 class="mt-3 text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Tambah Peralatan Baru</h1>
        <p class="mt-1 text-sm text-slate-600">Lengkapi informasi peralatan kantor yang akan ditambahkan ke katalog.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form method="POST" action="{{ route('equipments.store') }}" novalidate>
            @csrf
            @include('equipments._form', ['submitLabel' => 'Simpan Peralatan'])
        </form>
    </div>
</div>
@endsection
