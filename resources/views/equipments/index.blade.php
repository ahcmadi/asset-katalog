@extends('layouts.app')

@section('title', 'Daftar Peralatan - Katalog Peralatan Kantor')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Daftar Peralatan Kantor</h1>
            <span id="equipment-count" class="hidden inline-flex items-center rounded-full bg-slate-200/80 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                0 item
            </span>
        </div>
        <p class="mt-1 text-sm text-slate-600">
            @if($isAdmin)
                Kelola data inventaris peralatan kantor perusahaan.
            @else
                Lihat daftar inventaris peralatan kantor perusahaan (mode baca saja).
            @endif
        </p>
    </div>

    <div class="flex items-center gap-2.5 self-start sm:self-auto">
        <button
            type="button"
            id="btn-refresh"
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition cursor-pointer"
        >
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Muat Ulang</span>
        </button>

        @if($isAdmin)
            <a
                href="{{ route('equipments.create') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Peralatan</span>
            </a>
        @endif
    </div>
</div>

<div id="state-loading" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="p-6 space-y-4 animate-pulse">
        <div class="h-4 bg-slate-200 rounded w-1/4"></div>
        <div class="space-y-3 pt-2">
            <div class="h-10 bg-slate-100 rounded-lg"></div>
            <div class="h-10 bg-slate-100 rounded-lg"></div>
            <div class="h-10 bg-slate-100 rounded-lg"></div>
            <div class="h-10 bg-slate-100 rounded-lg"></div>
        </div>
    </div>
</div>

<div id="state-error" class="hidden bg-white rounded-2xl border border-rose-200 shadow-xs p-8 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600 mb-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>
    <h2 class="text-base font-semibold text-slate-900">Gagal memuat data peralatan</h2>
    <p id="error-message" class="mt-1 text-sm text-slate-600">Terjadi kesalahan saat menghubungi server. Silakan coba lagi.</p>
    <div class="mt-5">
        <button
            type="button"
            id="btn-retry"
            class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 transition cursor-pointer"
        >
            Coba Lagi
        </button>
    </div>
</div>

<div id="state-empty" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-xs p-10 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    </div>
    <h2 class="text-base font-semibold text-slate-900">Belum ada data peralatan</h2>
    <p class="mt-1 text-sm text-slate-500">Katalog peralatan kantor saat ini masih kosong.</p>
    @if($isAdmin)
        <div class="mt-5">
            <a
                href="{{ route('equipments.create') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Peralatan Pertama</span>
            </a>
        </div>
    @endif
</div>

<div id="state-data" class="hidden">
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kode</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Peralatan</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        @if($isAdmin)
                            <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="equipment-table-body" class="divide-y divide-slate-200 bg-white"></tbody>
            </table>
        </div>
    </div>

    <div id="equipment-card-list" class="md:hidden space-y-3"></div>
</div>

@if($isAdmin)
    <div id="delete-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="delete-modal-title" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div id="delete-modal-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] transition-opacity"></div>

            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-xl transition-all border border-slate-200">
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 id="delete-modal-title" class="text-base font-semibold text-slate-900">Hapus Peralatan</h3>
                        <p class="mt-1.5 text-sm text-slate-600">
                            Apakah Anda yakin ingin menghapus peralatan
                            <span id="delete-target-label" class="font-semibold text-slate-900"></span>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <form id="delete-form" method="POST" action="" class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        id="btn-cancel-delete"
                        class="inline-flex justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex justify-center rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 transition cursor-pointer"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const apiUrl = @json(route('api.equipments.index'));
        const isAdmin = @json($isAdmin);
        const editUrlTemplate = @json(route('equipments.edit', ['equipment' => '__ID__']));
        const destroyUrlTemplate = @json(route('equipments.destroy', ['equipment' => '__ID__']));

        const elLoading = document.getElementById('state-loading');
        const elError = document.getElementById('state-error');
        const elErrorMessage = document.getElementById('error-message');
        const elEmpty = document.getElementById('state-empty');
        const elData = document.getElementById('state-data');
        const elTableBody = document.getElementById('equipment-table-body');
        const elCardList = document.getElementById('equipment-card-list');
        const elCount = document.getElementById('equipment-count');
        const btnRefresh = document.getElementById('btn-refresh');
        const btnRetry = document.getElementById('btn-retry');

        const deleteModal = document.getElementById('delete-modal');
        const deleteModalBackdrop = document.getElementById('delete-modal-backdrop');
        const deleteTargetLabel = document.getElementById('delete-target-label');
        const deleteForm = document.getElementById('delete-form');
        const btnCancelDelete = document.getElementById('btn-cancel-delete');

        function setViewState(state) {
            elLoading.classList.toggle('hidden', state !== 'loading');
            elError.classList.toggle('hidden', state !== 'error');
            elEmpty.classList.toggle('hidden', state !== 'empty');
            elData.classList.toggle('hidden', state !== 'data');
        }

        function createStatusBadge(status) {
            const isActive = status === 'aktif';
            const badge = document.createElement('span');
            badge.className = isActive
                ? 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20'
                : 'inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20';

            const dot = document.createElement('span');
            dot.className = isActive ? 'h-1.5 w-1.5 rounded-full bg-emerald-500' : 'h-1.5 w-1.5 rounded-full bg-slate-400';

            const text = document.createElement('span');
            text.textContent = isActive ? 'Aktif' : 'Nonaktif';

            badge.appendChild(dot);
            badge.appendChild(text);
            return badge;
        }

        function openDeleteModal(item) {
            if (!deleteModal || !deleteForm) return;
            deleteTargetLabel.textContent = `${item.code} - ${item.name}`;
            deleteForm.action = destroyUrlTemplate.replace('__ID__', String(item.id));
            deleteModal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            if (!deleteModal) return;
            deleteModal.classList.add('hidden');
        }

        function createActionButtons(item, isMobile) {
            const wrapper = document.createElement('div');
            wrapper.className = isMobile
                ? 'flex items-center justify-end gap-2 pt-3 border-t border-slate-100'
                : 'inline-flex items-center justify-end gap-2';

            const editLink = document.createElement('a');
            editLink.href = editUrlTemplate.replace('__ID__', String(item.id));
            editLink.className = 'inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition';
            editLink.textContent = 'Ubah';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer';
            deleteButton.textContent = 'Hapus';
            deleteButton.addEventListener('click', () => openDeleteModal(item));

            wrapper.appendChild(editLink);
            wrapper.appendChild(deleteButton);
            return wrapper;
        }

        function renderEquipments(items) {
            elTableBody.innerHTML = '';
            elCardList.innerHTML = '';

            elCount.textContent = `${items.length} item`;
            elCount.classList.remove('hidden');

            if (items.length === 0) {
                setViewState('empty');
                return;
            }

            items.forEach((item) => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-slate-50/70 transition-colors';

                const tdCode = document.createElement('td');
                tdCode.className = 'whitespace-nowrap px-6 py-4';
                const codeSpan = document.createElement('span');
                codeSpan.className = 'inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-800';
                codeSpan.textContent = item.code;
                tdCode.appendChild(codeSpan);

                const tdName = document.createElement('td');
                tdName.className = 'px-6 py-4 text-sm font-medium text-slate-900';
                tdName.textContent = item.name;

                const tdCategory = document.createElement('td');
                tdCategory.className = 'whitespace-nowrap px-6 py-4 text-sm text-slate-600';
                tdCategory.textContent = item.category_name || item.category?.name || '-';

                const tdStatus = document.createElement('td');
                tdStatus.className = 'whitespace-nowrap px-6 py-4';
                tdStatus.appendChild(createStatusBadge(item.status));

                tr.appendChild(tdCode);
                tr.appendChild(tdName);
                tr.appendChild(tdCategory);
                tr.appendChild(tdStatus);

                if (isAdmin) {
                    const tdAction = document.createElement('td');
                    tdAction.className = 'whitespace-nowrap px-6 py-4 text-right';
                    tdAction.appendChild(createActionButtons(item, false));
                    tr.appendChild(tdAction);
                }

                elTableBody.appendChild(tr);

                const card = document.createElement('div');
                card.className = 'rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs space-y-3';

                const cardTop = document.createElement('div');
                cardTop.className = 'flex items-center justify-between gap-2';

                const cardCode = document.createElement('span');
                cardCode.className = 'inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-800';
                cardCode.textContent = item.code;

                cardTop.appendChild(cardCode);
                cardTop.appendChild(createStatusBadge(item.status));

                const cardBody = document.createElement('div');
                const cardTitle = document.createElement('h3');
                cardTitle.className = 'text-sm font-semibold text-slate-900';
                cardTitle.textContent = item.name;

                const cardCategory = document.createElement('p');
                cardCategory.className = 'mt-0.5 text-xs text-slate-500';
                cardCategory.textContent = item.category_name || item.category?.name || '-';

                cardBody.appendChild(cardTitle);
                cardBody.appendChild(cardCategory);

                card.appendChild(cardTop);
                card.appendChild(cardBody);

                if (isAdmin) {
                    card.appendChild(createActionButtons(item, true));
                }

                elCardList.appendChild(card);
            });

            setViewState('data');
        }

        async function loadEquipments() {
            setViewState('loading');
            elCount.classList.add('hidden');

            try {
                const response = await fetch(apiUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (response.status === 401) {
                    window.location.href = @json(route('login'));
                    return;
                }

                if (!response.ok) {
                    throw new Error(`Server mengembalikan status HTTP ${response.status}.`);
                }

                const payload = await response.json();
                const items = Array.isArray(payload.data) ? payload.data : [];
                renderEquipments(items);
            } catch (error) {
                elErrorMessage.textContent = error?.message
                    ? `Gagal memuat daftar peralatan: ${error.message}`
                    : 'Terjadi kesalahan saat menghubungi server. Silakan coba lagi.';
                setViewState('error');
            }
        }

        btnRefresh?.addEventListener('click', loadEquipments);
        btnRetry?.addEventListener('click', loadEquipments);
        btnCancelDelete?.addEventListener('click', closeDeleteModal);
        deleteModalBackdrop?.addEventListener('click', closeDeleteModal);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

        document.addEventListener('DOMContentLoaded', loadEquipments);
    })();
</script>
@endpush
