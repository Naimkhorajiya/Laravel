@extends('layouts.app')

@section('title', 'Billing & Invoices - MediCare')
@section('header_title', 'Hospital Financial Invoices & Payments')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Patient Billing & Statements</h3>
            <p class="text-xs text-slate-400">Manage consultation charges, pharmacy bills, payment receipts and dues</p>
        </div>

        <button onclick="document.getElementById('addBillModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Generate New Bill Invoice</span>
        </button>
    </div>

    <!-- Billing Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Invoice No & Date</th>
                        <th class="p-4">Patient Name</th>
                        <th class="p-4">Breakdown (Consultation / Meds)</th>
                        <th class="p-4">Total Invoice Amount</th>
                        <th class="p-4">Status & Method</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($bills as $bill)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <span class="text-[10px] font-mono font-bold text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded border border-teal-500/20">{{ $bill->invoice_number }}</span>
                                <p class="text-[11px] text-slate-400 mt-1">Due: {{ \Carbon\Carbon::parse($bill->due_date)->format('M d, Y') }}</p>
                            </td>

                            <td class="p-4">
                                <h4 class="font-bold text-white text-sm">{{ $bill->patient->name ?? 'Patient' }}</h4>
                                <p class="text-[11px] text-slate-400">PAT-{{ 1000 + $bill->patient_id }}</p>
                            </td>

                            <td class="p-4 text-slate-300">
                                <p>Consult: ₹{{ number_format($bill->consultation_fee, 2) }} | Meds: ₹{{ number_format($bill->medicine_fee, 2) }}</p>
                                <span class="text-[10px] text-slate-400">Tax: ₹{{ number_format($bill->tax, 2) }}</span>
                            </td>

                            <td class="p-4 font-black text-emerald-400 text-sm">
                                ₹{{ number_format($bill->total_amount, 2) }}
                            </td>

                            <td class="p-4">
                                @if($bill->status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        <i class="fa-solid fa-circle-check mr-1"></i> Paid ({{ $bill->payment_method ?? 'Cash' }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        <i class="fa-solid fa-clock mr-1"></i> Unpaid
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if($bill->status !== 'paid')
                                        <form action="{{ route('billing.pay', $bill) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="payment_method" value="Cash / Card / UPI">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-500 text-emerald-400 hover:text-slate-950 font-bold text-[11px] transition-all">
                                                Collect Payment
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('billing.show', $bill) }}" class="px-3 py-1.5 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-[11px] transition-all inline-flex items-center gap-1">
                                        <i class="fa-solid fa-receipt"></i> Print Bill
                                    </a>

                                    <form action="{{ route('billing.destroy', $bill) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this invoice?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Invoice">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bills->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $bills->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Add Bill Modal -->
<div id="addBillModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-file-invoice-dollar text-teal-400"></i>
                <span>Generate Patient Invoice</span>
            </h3>
            <button onclick="document.getElementById('addBillModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('billing.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Select Patient *</label>
                <select name="patient_id" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (PAT-{{ 1000 + $p->id }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Consultation Fee (₹) *</label>
                    <input type="number" step="0.01" name="consultation_fee" value="500.00" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Medicine Charges (₹)</label>
                    <input type="number" step="0.01" name="medicine_fee" value="0.00" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Other Lab Charges (₹)</label>
                    <input type="number" step="0.01" name="other_charges" value="50.00" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Tax Amount (₹)</label>
                    <input type="number" step="0.01" name="tax" value="25.00" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Payment Status *</label>
                    <select name="status" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                        <option value="unpaid">Unpaid</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Payment Mode</label>
                    <select name="payment_method" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                        <option value="UPI / Online">UPI / GPay</option>
                        <option value="Cash">Cash</option>
                        <option value="Credit / Debit Card">Credit / Debit Card</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addBillModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-900 text-slate-300 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-teal-500 text-slate-950 font-bold">Generate Invoice</button>
            </div>
        </form>
    </div>
</div>
@endsection
