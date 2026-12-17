@if($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900">
        <div class="flex items-start gap-2.5">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold">Periksa kembali data yang Anda masukkan:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-800">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 mb-1.5">
            Kode Peralatan <span class="text-rose-600">*</span>
        </label>
        <input
            type="text"
            id="code"
            name="code"
            value="{{ old('code', $equipment->code ?? '') }}"
            required
            maxlength="50"
            placeholder="Contoh: ELK-003"
            class="block w-full rounded-lg border px-3.5 py-2.5 text-sm font-mono text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('code') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 bg-white' }}"
        >
        <p class="mt-1 text-xs text-slate-500">Kode harus unik untuk setiap peralatan.</p>
        @error('code')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nama Peralatan <span class="text-rose-600">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $equipment->name ?? '') }}"
            required
            maxlength="150"
            placeholder="Contoh: Monitor Dell UltraSharp 24 Inch"
            class="block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 bg-white' }}"
        >
        @error('name')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">
            Kategori <span class="text-rose-600">*</span>
        </label>
        <select
            id="category_id"
            name="category_id"
            required
            class="block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('category_id') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300 bg-white' }}"
        >
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected((string) old('category_id', $equipment->category_id ?? '') === (string) $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <span class="block text-sm font-medium text-slate-700 mb-2">
            Status <span class="text-rose-600">*</span>
        </span>
        @php
            $currentStatus = old('status', $equipment->status ?? \App\Models\Equipment::STATUS_ACTIVE);
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="relative flex items-center gap-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/40 has-[:checked]:ring-1 has-[:checked]:ring-indigo-500 p-3.5 cursor-pointer transition">
                <input
                    type="radio"
                    name="status"
                    value="aktif"
                    @checked($currentStatus === 'aktif')
                    class="h-4 w-4 text-indigo-600 border-slate-300 focus:ring-indigo-500"
                >
                <div>
                    <span class="block text-sm font-semibold text-slate-900">Aktif</span>
                    <span class="block text-xs text-slate-500">Peralatan tersedia dan digunakan</span>
                </div>
            </label>

            <label class="relative flex items-center gap-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/40 has-[:checked]:ring-1 has-[:checked]:ring-indigo-500 p-3.5 cursor-pointer transition">
                <input
                    type="radio"
                    name="status"
                    value="nonaktif"
                    @checked($currentStatus === 'nonaktif')
                    class="h-4 w-4 text-indigo-600 border-slate-300 focus:ring-indigo-500"
                >
                <div>
                    <span class="block text-sm font-semibold text-slate-900">Nonaktif</span>
                    <span class="block text-xs text-slate-500">Tidak aktif atau dalam perbaikan</span>
                </div>
            </label>
        </div>
        @error('status')
            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 pt-5 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
    <a
        href="{{ route('equipments.index') }}"
        class="inline-flex justify-center items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
    >
        Batal
    </a>
    <button
        type="submit"
        class="inline-flex justify-center items-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer"
    >
        {{ $submitLabel }}
    </button>
</div>
