<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index()
    {
        return view('admin.unit.index');
    }

    public function manage()
    {
        $units = Unit::latest()->get();

        return view('admin.unit.manage', compact('units'));
    }

    public function new(Request $request)
    {
        Unit::create($this->validateData($request));

        return back()->with('message', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        return view('admin.unit.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $unit->update($this->validateData($request, $unit));

        return redirect()->route('unit.manage')->with('message', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('unit.manage')->with('message', 'Unit deleted successfully.');
    }

    private function validateData(Request $request, ?Unit $unit = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('units')->ignore($unit)],
            'code'        => ['required', 'string', 'max:20', Rule::unique('units')->ignore($unit)],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}