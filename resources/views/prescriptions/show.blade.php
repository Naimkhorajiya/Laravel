@extends('layouts.app')

@section('title', 'Prescription #' . $prescription->prescription_number)
@section('header_title', 'Print Prescription Letterhead')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Action Buttons -->
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('prescriptions.index') }}" class="text-xs text-slate-400 hover:text-white font-medium flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Prescriptions
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20">
            <i class="fa-solid fa-print"></i> Print Prescription Document
        </button>
    </div>

    <!-- Official Printable Letterhead Card -->
    <div class="bg-white text-slate-900 p-8 rounded-2xl shadow-2xl space-y-6 border border-slate-200" id="printableArea">
        <!-- Letterhead Header -->
        <div class="flex items-start justify-between border-b-2 border-teal-600 pb-6">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black tracking-tight text-slate-900">MediCare Super-Speciality Hospital</h1>
                        <p class="text-xs text-slate-600">Central Healthcare Complex, Ring Road, Rajkot</p>
                    </div>
                </div>
            </div>

            <div class="text-right">
                <h3 class="text-base font-bold text-teal-800">{{ $prescription->doctor->name ?? 'Dr. Specialist' }}</h3>
                <p class="text-xs font-semibold text-slate-600">{{ $prescription->doctor->specialization ?? 'Department of Medicine' }}</p>
                <p class="text-[11px] text-slate-500 font-mono">Reg. No: MCI-{{ 4000 + ($prescription->doctor->id ?? 1) }}</p>
            </div>
        </div>

        <!-- Patient Metadata Box -->
        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl text-xs border border-slate-200">
            <div>
                <p><span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Patient Name:</span> <strong class="text-slate-900 text-sm ml-1">{{ $prescription->patient->name }}</strong></p>
                <p class="mt-1"><span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Gender / Age:</span> <span class="ml-1">{{ $prescription->patient->gender ?? 'Male' }} / {{ \Carbon\Carbon::parse($prescription->patient->dob)->age ?? 'N/A' }} Yrs</span></p>
            </div>
            <div class="text-right">
                <p><span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Rx No:</span> <strong class="text-teal-700 font-mono text-xs ml-1">{{ $prescription->prescription_number }}</strong></p>
                <p class="mt-1"><span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Date:</span> <span class="ml-1">{{ \Carbon\Carbon::parse($prescription->created_at)->format('d M Y, h:i A') }}</span></p>
            </div>
        </div>

        <!-- Clinical Diagnosis -->
        <div class="space-y-1">
            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Clinical Diagnosis:</h4>
            <p class="text-sm font-semibold text-slate-900 bg-teal-50 px-3 py-2 rounded-lg border border-teal-100">{{ $prescription->diagnosis }}</p>
        </div>

        <!-- Prescribed Medication Items Table -->
        <div class="space-y-2">
            <h4 class="text-sm font-black text-teal-800 flex items-center gap-1.5 uppercase tracking-wider">
                <span class="text-lg">Rx</span> Prescribed Medicines
            </h4>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-300 text-[11px] font-bold text-slate-700">
                        <th class="py-2.5 px-3">#</th>
                        <th class="py-2.5 px-3">Medicine Name</th>
                        <th class="py-2.5 px-3">Dosage</th>
                        <th class="py-2.5 px-3">Frequency</th>
                        <th class="py-2.5 px-3 text-center">Duration</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($prescription->items as $index => $item)
                        <tr>
                            <td class="py-3 px-3 text-slate-400 font-bold">{{ $index + 1 }}</td>
                            <td class="py-3 px-3 font-bold text-slate-900">{{ $item->medicine_name }}</td>
                            <td class="py-3 px-3 text-slate-700 font-semibold">{{ $item->dosage }}</td>
                            <td class="py-3 px-3 text-teal-700 font-bold">{{ $item->frequency }}</td>
                            <td class="py-3 px-3 text-center font-bold text-slate-800">{{ $item->duration_days }} Days</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($prescription->notes)
            <div class="border-t border-slate-200 pt-4 text-xs">
                <h5 class="font-bold text-slate-700 mb-1">Doctor Advice & Notes:</h5>
                <p class="text-slate-600 italic bg-slate-50 p-3 rounded-lg border border-slate-200">{{ $prescription->notes }}</p>
            </div>
        @endif

        <!-- Doctor Stamp / Signature Footer -->
        <div class="pt-12 flex items-end justify-between text-xs text-slate-500 border-t border-slate-200">
            <div>
                <p class="text-[10px] italic">* Valid for 30 days from date of issue.</p>
                <p class="text-[10px]">Emergency Hotline: +91 98765 00000</p>
            </div>
            <div class="text-center">
                <div class="h-10 border-b border-slate-400 mb-1 w-44"></div>
                <p class="font-bold text-slate-900">{{ $prescription->doctor->name ?? 'Dr. Specialist' }}</p>
                <p class="text-[10px] text-slate-500 uppercase tracking-wider">Authorized Physician Signature</p>
            </div>
        </div>

    </div>

</div>

<style>
    @media print {
        body { background: white !important; color: black !important; }
        .no-print, aside, header, footer { display: none !important; }
        .pl-64 { padding-left: 0 !important; }
        #printableArea { border: none !important; shadow: none !important; width: 100% !important; }
    }
</style>
@endsection
