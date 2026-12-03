<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends Controller
{
    public function manage()
    {
        $customers = Customer::withCount('addresses')->latest()->get();

        return view('admin.customer.manage', compact('customers'));
    }

    public function show(Customer $customer)
    {
        $customer->load('addresses');

        return view('admin.customer.show', compact('customer'));
    }

    public function toggleStatus(Customer $customer)
    {
        $customer->update(['status' => ! $customer->status]);

        return back()->with('message', 'Customer status updated successfully.');
    }
}