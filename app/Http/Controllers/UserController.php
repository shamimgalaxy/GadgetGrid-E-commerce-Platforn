<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.user.index');
    }

    public function manage()
    {
        $users = User::latest()->get();

        return view('admin.user.manage', compact('users'));
    }

    public function new(Request $request)
    {
        User::create($this->validateData($request));

        return back()->with('message', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validateData($request, $user);

        if ($user->id === auth()->id() && (int) $data['status'] === 2) {
            return back()->withInput()->withErrors(['status' => 'You cannot unpublish your own account.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('user.manage')->with('message', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('user.manage')->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return redirect()->route('user.manage')->with('message', 'User deleted successfully.');
    }

    private function validateData(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'status'   => ['required', 'in:1,2'],
        ]);
    }
}