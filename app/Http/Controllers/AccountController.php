<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function dashboard()
    {
        $customer = Auth::guard('customer')->user();

        return view('account.dashboard', compact('customer'));
    }
}