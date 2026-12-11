@extends('layouts.app')

@section('title', 'Hospital Analytics - MediCare')
@section('header_title', 'Hospital Reports & Executive Analytics')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="glass-card p-6 rounded-2xl space-y-2 border-l-4 border-l-emerald-500">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Revenue Paid</span>
            <h3 class="text-3xl font-black text-emerald-400">₹{{ number_format($revenueTotal, 2) }}</h3>
            <p class="text-xs text-slate-400">Total collected via Cash, Cards, and UPI</p>
        </div>

        <div class="glass-card p-6 rounded-2xl space-y-2 border-l-4 border-l-rose-500">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Outstanding Unpaid Dues</span>
            <h3 class="text-3xl font-black text-rose-400">₹{{ number_format($unpaidTotal, 2) }}</h3>
            <p class="text-xs text-slate-400">Pending patient invoice collections</p>
        </div>

        <div class="glass-card p-6 rounded-2xl space-y-2 border-l-4 border-l-teal-500">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Appointments Handled</span>
            <h3 class="text-3xl font-black text-white">{{ $totalAppointments }}</h3>
            <div class="flex items-center gap-2 text-[11px] font-semibold mt-1">
                <span class="text-emerald-400">{{ $completedAppointments }} Completed</span> |
                <span class="text-amber-400">{{ $pendingAppointments }} Pending</span>
            </div>
        </div>
    </div>

    <!-- Analytical Breakdown Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Department Appointment Load Report -->
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-teal-400"></i>
                    <span>Department Patient Load</span>
                </span>
                <span class="text-xs text-slate-400">Consultation Volume</span>
            </h3>

            <div class="space-y-3">
                @foreach($departments as $dept)
                    @php
                        $percentage = $totalAppointments > 0 ? round(($dept->appointments_count / $totalAppointments) * 100) : 0;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-200">{{ $dept->name }}</span>
                            <span class="font-mono text-teal-400 font-bold">{{ $dept->appointments_count }} Appts ({{ $percentage }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-900 overflow-hidden border border-slate-800">
                            <div class="h-full bg-gradient-to-r from-teal-500 to-emerald-400 rounded-full" style="width: {{ max($percentage, 5) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Doctor Activity Report -->
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-user-md text-emerald-400"></i>
                    <span>Doctor Performance & Consultations</span>
                </span>
                <span class="text-xs text-slate-400">Active Roster</span>
            </h3>

            <div class="space-y-3 text-xs">
                @foreach($doctors as $doc)
                    <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-white">{{ $doc->name }}</h4>
                            <p class="text-[11px] text-teal-400">{{ $doc->specialization }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs">
                                {{ $doc->doctor_appointments_count }} Visits
                            </span>
                            <p class="text-[10px] text-slate-400 mt-0.5">Fee: ₹{{ $doc->consultation_fee }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Medicine Stock Inventory Summary -->
    <div class="glass-card p-6 rounded-2xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
            <i class="fa-solid fa-boxes-stacked text-amber-400"></i>
            <span>Pharmacy Stock Levels & Expiry Report</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($medicines as $med)
                <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-1">
                    <h4 class="font-bold text-white text-xs">{{ $med->name }}</h4>
                    <p class="text-[11px] text-slate-400">{{ $med->category }}</p>
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-xs font-mono font-bold text-emerald-400">₹{{ number_format($med->unit_price, 2) }}</span>
                        <span class="text-xs font-bold {{ $med->stock_quantity <= 100 ? 'text-amber-400' : 'text-slate-300' }}">
                            {{ $med->stock_quantity }} units
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
