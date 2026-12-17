<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Equipment::class);

        return view('equipments.index');
    }

    public function create(): View
    {
        Gate::authorize('create', Equipment::class);

        $categories = Category::orderBy('name')->get();

        return view('equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        Gate::authorize('create', Equipment::class);

        $equipment = Equipment::create($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', "Peralatan \"{$equipment->name}\" berhasil ditambahkan.");
    }

    public function edit(Equipment $equipment): View
    {
        Gate::authorize('update', $equipment);

        $categories = Category::orderBy('name')->get();

        return view('equipments.edit', compact('equipment', 'categories'));
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        Gate::authorize('update', $equipment);

        $equipment->update($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', "Peralatan \"{$equipment->name}\" berhasil diperbarui.");
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        Gate::authorize('delete', $equipment);

        $name = $equipment->name;
        $equipment->delete();

        return redirect()
            ->route('equipments.index')
            ->with('success', "Peralatan \"{$name}\" berhasil dihapus.");
    }
}
