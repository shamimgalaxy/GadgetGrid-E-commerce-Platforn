<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    public function index()
    {
        return view('admin.color.index');
    }

    public function manage()
    {
        $colors = Color::latest()->get();

        return view('admin.color.manage', compact('colors'));
    }

    public function new(Request $request)
    {
        Color::create($this->validateData($request));

        return back()->with('message', 'Color created successfully.');
    }

    public function edit(Color $color)
    {
        return view('admin.color.edit', compact('color'));
    }

    public function update(Request $request, Color $color)
    {
        $color->update($this->validateData($request, $color));

        return redirect()->route('color.manage')->with('message', 'Color updated successfully.');
    }

    public function destroy(Color $color)
    {
        $color->delete();

        return redirect()->route('color.manage')->with('message', 'Color deleted successfully.');
    }

    private function validateData(Request $request, ?Color $color = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('colors')->ignore($color)],
            'code'        => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/', Rule::unique('colors')->ignore($color)],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}