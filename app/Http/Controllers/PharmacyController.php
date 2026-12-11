<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    public function index()
    {
        $medicines = Medicine::latest()->paginate(10);
        return view('pharmacy.index', compact('medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'stock_quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        Medicine::create($validated);

        return redirect()->route('pharmacy.index')->with('success', 'Medicine stock added successfully!');
    }

    public function updateStock(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $medicine->update(['stock_quantity' => $validated['stock_quantity']]);

        return redirect()->back()->with('success', 'Medicine stock updated!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('pharmacy.index')->with('success', 'Medicine removed from inventory.');
    }
}
