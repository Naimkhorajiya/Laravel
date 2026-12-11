@extends('layouts.app')

@section('title', 'Pharmacy Inventory - MediCare')
@section('header_title', 'Pharmacy Medicine Stock & Inventory')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Hospital Pharmacy Stock</h3>
            <p class="text-xs text-slate-400">Manage medicine inventory, stock quantities, pricing, and expiration dates</p>
        </div>

        <button onclick="document.getElementById('addMedicineModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Add Medicine to Stock</span>
        </button>
    </div>

    <!-- Inventory Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Medicine & Brand</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Stock Quantity</th>
                        <th class="p-4">Unit Price</th>
                        <th class="p-4">Expiry Date</th>
                        <th class="p-4 text-right">Update Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($medicines as $med)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <h4 class="font-bold text-white text-sm">{{ $med->name }}</h4>
                                <span class="text-[11px] text-slate-400 font-medium">{{ $med->brand ?? 'Generic' }}</span>
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold bg-slate-800 text-teal-300 border border-slate-700">
                                    {{ $med->category }}
                                </span>
                            </td>

                            <td class="p-4">
                                @if($med->stock_quantity <= 50)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        {{ $med->stock_quantity }} (Critical Low)
                                    </span>
                                @elseif($med->stock_quantity <= 100)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        {{ $med->stock_quantity }} (Low Stock)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $med->stock_quantity }} Units
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 font-bold text-emerald-400">
                                ₹{{ number_format($med->unit_price, 2) }}
                            </td>

                            <td class="p-4 text-slate-300">
                                {{ $med->expiry_date ? \Carbon\Carbon::parse($med->expiry_date)->format('M d, Y') : 'N/A' }}
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('pharmacy.update-stock', $med) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="stock_quantity" value="{{ $med->stock_quantity }}" min="0" class="w-20 px-2.5 py-1 bg-slate-900 border border-slate-700 rounded-lg text-slate-100 text-xs text-center focus:border-teal-500">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-[11px] transition-all">
                                            Update
                                        </button>
                                    </form>

                                    <form action="{{ route('pharmacy.destroy', $med) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this medicine from stock?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Medicine">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">No medicines found in pharmacy stock.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($medicines->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Add Medicine Modal -->
<div id="addMedicineModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-pills text-teal-400"></i>
                <span>Add Medicine Stock</span>
            </h3>
            <button onclick="document.getElementById('addMedicineModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('pharmacy.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Medicine Name *</label>
                <input type="text" name="name" placeholder="e.g. Dolo 650mg" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Category *</label>
                    <input type="text" name="category" placeholder="Analgesic / Antibiotic" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Brand / Manufacturer</label>
                    <input type="text" name="brand" placeholder="Micro Labs" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" value="100" min="0" required class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Unit Price (₹) *</label>
                    <input type="number" step="0.01" name="unit_price" value="5.00" min="0" required class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date" class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addMedicineModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-900 text-slate-300 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-teal-500 text-slate-950 font-bold">Add Medicine Stock</button>
            </div>
        </form>
    </div>
</div>
@endsection
