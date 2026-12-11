@extends('layouts.app')

@section('title', 'Invoice #' . $bill->invoice_number)
@section('header_title', 'Print Financial Receipt Statement')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Action Buttons -->
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('billing.index') }}" class="text-xs text-slate-400 hover:text-white font-medium flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Invoices List
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20">
            <i class="fa-solid fa-print"></i> Print Official Receipt
        </button>
    </div>

    <!-- Official Printable Invoice Box -->
    <div class="bg-white text-slate-900 p-8 rounded-2xl shadow-2xl space-y-6 border border-slate-200" id="printableInvoice">
        <!-- Header -->
        <div class="flex items-start justify-between border-b-2 border-slate-800 pb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-teal-400 flex items-center justify-center text-2xl font-bold">
                    <i class="fa-solid fa-hospital"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">MediCare Super-Speciality Hospital</h1>
                    <p class="text-xs text-slate-600">Central Billing & Accounts Desk | GSTIN: 24AAACM1234F1Z0</p>
                </div>
            </div>

            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $bill->status === 'paid' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                    INVOICE {{ strtoupper($bill->status) }}
                </span>
                <p class="text-xs font-mono font-bold text-slate-800 mt-2">{{ $bill->invoice_number }}</p>
                <p class="text-[11px] text-slate-500">Date: {{ \Carbon\Carbon::parse($bill->created_at)->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Billed To Details -->
        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl text-xs border border-slate-200">
            <div>
                <h4 class="font-bold text-slate-500 uppercase tracking-wider text-[10px]">Billed To Patient:</h4>
                <p class="text-base font-bold text-slate-900 mt-0.5">{{ $bill->patient->name }}</p>
                <p class="text-slate-600">Patient ID: PAT-{{ 1000 + $bill->patient_id }}</p>
                <p class="text-slate-600">Phone: {{ $bill->patient->phone ?? 'N/A' }}</p>
            </div>

            <div class="text-right">
                <h4 class="font-bold text-slate-500 uppercase tracking-wider text-[10px]">Consultation Ref:</h4>
                <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $bill->appointment->doctor->name ?? 'Specialist Consultation' }}</p>
                <p class="text-slate-600">Dept: {{ $bill->appointment->department->name ?? 'General Medicine' }}</p>
                <p class="text-slate-600">Payment Mode: <strong>{{ $bill->payment_method ?? 'Pending' }}</strong></p>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-100 border-b-2 border-slate-300 font-bold text-slate-800 uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-3">Particulars / Medical Services</th>
                    <th class="py-3 px-3 text-right">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <tr>
                    <td class="py-3 px-3 font-semibold text-slate-900">Specialist Consultation Fee</td>
                    <td class="py-3 px-3 text-right font-mono font-bold text-slate-900">₹{{ number_format($bill->consultation_fee, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-3 px-3 font-semibold text-slate-900">Pharmacy & Dispensed Medicines</td>
                    <td class="py-3 px-3 text-right font-mono font-bold text-slate-900">₹{{ number_format($bill->medicine_fee, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-3 px-3 font-semibold text-slate-900">Hospital Equipment & Registration Fee</td>
                    <td class="py-3 px-3 text-right font-mono font-bold text-slate-900">₹{{ number_format($bill->other_charges, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-3 px-3 font-semibold text-slate-900">GST / Taxes (5%)</td>
                    <td class="py-3 px-3 text-right font-mono font-bold text-slate-900">₹{{ number_format($bill->tax, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="bg-slate-900 text-white font-black text-sm">
                    <td class="py-3 px-3 rounded-l-xl uppercase tracking-wider">Total Amount Billed</td>
                    <td class="py-3 px-3 text-right font-mono text-emerald-400 rounded-r-xl">₹{{ number_format($bill->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Receipt Stamp Footer -->
        <div class="pt-8 flex items-end justify-between text-xs text-slate-500 border-t border-slate-200">
            <div>
                <p class="font-bold text-slate-800">Terms & Conditions:</p>
                <p class="text-[10px]">1. Payment is non-refundable once receipt is issued.</p>
                <p class="text-[10px]">2. Retain this invoice copy for medical insurance reimbursement claim.</p>
            </div>

            <div class="text-center">
                <div class="h-10 border-b border-slate-400 mb-1 w-40"></div>
                <p class="font-bold text-slate-900">Accounts Officer</p>
                <p class="text-[10px] text-slate-500 uppercase">Authorized Hospital Seal</p>
            </div>
        </div>

    </div>

</div>

<style>
    @media print {
        body { background: white !important; color: black !important; }
        .no-print, aside, header, footer { display: none !important; }
        .pl-64 { padding-left: 0 !important; }
        #printableInvoice { border: none !important; shadow: none !important; width: 100% !important; }
    }
</style>
@endsection
