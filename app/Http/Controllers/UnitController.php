<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::paginate(10);
        return view('owner.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:units',
            'description' => 'nullable|string'
        ]);

        Unit::create($request->all());
        return redirect()->route('owner.units.index')->with('success', 'Satuan berhasil ditambahkan');
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:units,code,' . $unit->id,
            'description' => 'nullable|string'
        ]);

        $unit->update($request->all());
        return redirect()->route('owner.units.index')->with('success', 'Satuan berhasil diupdate');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->products()->count() > 0) {
            return redirect()->route('owner.units.index')->with('error', 'Satuan tidak dapat dihapus karena masih digunakan');
        }
        
        $unit->delete();
        return redirect()->route('owner.units.index')->with('success', 'Satuan berhasil dihapus');
    }
}