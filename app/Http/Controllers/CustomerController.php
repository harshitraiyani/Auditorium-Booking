<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::withCount('bookings')
            ->when($request->q, fn ($query, $q) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('phone', 'like', "%$q%");
            }))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        Customer::create($this->withoutEmptyPassword($this->validated($request)));

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->withoutEmptyPassword($this->validated($request, $customer)));

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->bookings()->exists()) {
            return back()->with('error', 'This customer has bookings and cannot be deleted.');
        }
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    // An empty password field means "keep the old password"
    private function withoutEmptyPassword(array $data): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['email_verified_at'] = now();   // the admin trusts this customer
        }

        return $data;
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer)],
            'phone'   => 'required|digits_between:10,15',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',   // lets the customer log in to the portal
        ]);
    }
}
