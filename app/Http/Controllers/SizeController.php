<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SizeController extends Controller
{
    public function index()
    {
        return view('admin.size.index');
    }

    public function manage()
    {
        $sizes = Size::latest()->get();

        return view('admin.size.manage', compact('sizes'));
    }

    public function new(Request $request)
    {
        Size::create($this->validateData($request));

        return back()->with('message', 'Size created successfully.');
    }

    public function edit(Size $size)
    {
        return view('admin.size.edit', compact('size'));
    }

    public function update(Request $request, Size $size)
    {
        $size->update($this->validateData($request, $size));

        return redirect()->route('size.manage')->with('message', 'Size updated successfully.');
    }

    public function destroy(Size $size)
    {
        $size->delete();

        return redirect()->route('size.manage')->with('message', 'Size deleted successfully.');
    }

    private function validateData(Request $request, ?Size $size = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('sizes')->ignore($size)],
            'code'        => ['required', 'string', 'max:20', Rule::unique('sizes')->ignore($size)],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:1,2'],
        ]);
    }
}