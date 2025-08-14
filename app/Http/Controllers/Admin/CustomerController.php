<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
        }

        $customers = $query->latest()->paginate(10); // Ambil 10 data per halaman

        return view('home', compact('customers'));
    }

    /**
     * Menampilkan form untuk membuat pelanggan baru.
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Menyimpan pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric|unique:customers,phone', // Diubah menjadi numeric
            'email' => 'nullable|email|unique:customers,email|ends_with:@gmail.com', // Ditambahkan ends_with
            'address' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()->route('home')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail pelanggan dan riwayat servisnya.
     */
    public function show(Customer $customer)
    {
        // Load relasi services
        $customer->load('services');
        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Menampilkan form untuk mengedit data pelanggan.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Memperbarui data pelanggan di database.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric|unique:customers,phone,' . $customer->id, // Diubah menjadi numeric
            'email' => 'nullable|email|unique:customers,email,' . $customer->id . '|ends_with:@gmail.com', // Ditambahkan ends_with
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('home')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Menghapus data pelanggan dari database.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('home')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}
