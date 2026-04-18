<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $customers = Customer::query()
        ->when($request->search, function ($query, $search) {
            $query->where('nama_customer', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
        })
        ->paginate(5);

    return view('customer.index', compact('customers'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_hp'         => 'required|string|unique:customers|max:20',
            'alamat'        => 'required|string|max:100',
        ]);

        Customer::create($data);

        return redirect()->route('customer.index')
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20|unique:customers,no_hp,' . $customer->id,
            'alamat' => 'required|string|max:100',
        ]);

        $customer->update($data);

        return redirect()->route('customer.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        $customer->delete();

        return redirect()->route('customer.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }
}