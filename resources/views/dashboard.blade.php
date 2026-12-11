@extends('layouts.app')

@section('title', 'Dashboard - MediCare Health')
@section('header_title', 'Hospital Executive Dashboard')

@section('content')
<!-- Hero Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="glass-card p-5 rounded-2xl flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Patients</p>
            <h3 class="text-2xl font-black text-white mt-1">{{ $stats['total_patients'] }}</h3>
            <span class="text-[11px] text-emerald-400 flex items-center gap-1 mt-1 font-medium">
                <i class="fa-solid fa-arrow-trend-up"></i> Registered Records
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center text-xl">
            <i class="fa-solid fa-hospital-user"></i>
        </div>
    </div>

    <div class="glass-card p-5 rounded-2xl flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Doctors</p>
            <h3 class="text-2xl font-black text-white mt-1">{{ $stats['total_doctors'] }}</h3>
            <span class="text-[11px] text-teal-400 flex items-center gap-1 mt-1 font-medium">
                <i class="fa-solid fa-user-doctor"></i> Active Specialists
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 flex items-center justify-center text-xl">
            <i class="fa-solid fa-user-md"></i>
        </div>
    </div>

    <div class="glass-card p-5 rounded-2xl flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Appointments</p>
            <h3 class="text-2xl font-black text-white mt-1">{{ $stats['total_appointments'] }}</h3>
            <span class="text-[11px] text-amber-400 flex items-center gap-1 mt-1 font-medium">
                <i class="fa-solid fa-clock"></i> {{ $stats['pending_appointments'] }} Pending
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-xl">
            <i class="fa-solid fa-calendar-check"></i>
        </div>
    </div>

    <div class="glass-card p-5 rounded-2xl flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Hospital Revenue</p>
            <h3 class="text-2xl font-black text-emerald-400 mt-1">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
            <span class="text-[11px] text-emerald-400 flex items-center gap-1 mt-1 font-medium">
                <i class="fa-solid fa-circle-check"></i> Invoices Paid
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
    </div>
</div>

<!-- Main Dashboard Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Recent Appointments Table (2 cols) -->
    <div class="lg:col-span-2 glass-card p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-calendar-alt text-teal-400"></i>
                    <span>Recent Appointments</span>
                </h3>
                <p class="text-xs text-slate-400">Latest consultations scheduled across departments</p>
            </div>
            <a href="{{ route('appointments.index') }}" class="text-xs text-teal-400 hover:underline font-semibold flex items-center gap-1">
                View All <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Patient / Appt No</th>
                        <th class="pb-3">Doctor / Dept</th>
                        <th class="pb-3">Date & Time</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($recentAppointments as $apt)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-3">
                                <p class="font-semibold text-white">{{ $apt->patient->name ?? 'N/A' }}</p>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $apt->appointment_number }}</span>
                            </td>
                            <td class="py-3">
                                <p class="text-slate-200">{{ $apt->doctor->name ?? 'Unassigned' }}</p>
                                <span class="text-[10px] text-teal-400">{{ $apt->department->name ?? 'General' }}</span>
                            </td>
                            <td class="py-3 text-slate-300">
                                <p>{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}</p>
                                <span class="text-[10px] text-slate-400">{{ $apt->appointment_time }}</span>
                            </td>
                            <td class="py-3">
                                @if($apt->status === 'confirmed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Confirmed</span>
                                @elseif($apt->status === 'completed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">Completed</span>
                                @elseif($apt->status === 'pending')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">Cancelled</span>
                                @endif
                            </td>
                            <td class="py-3 text-right">
                                <a href="{{ route('prescriptions.create', ['appointment_id' => $apt->id]) }}" class="px-2.5 py-1 rounded-lg bg-teal-500/10 text-teal-400 hover:bg-teal-500 hover:text-slate-950 font-semibold text-[11px] transition-all">
                                    Prescribe
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Sidebar (Departments & Pharmacy Alerts) -->
    <div class="space-y-6">
        <!-- Hospital Departments -->
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-clinic-medical text-teal-400"></i>
                <span>Specialized Departments</span>
            </h3>
            
            <div class="space-y-2.5">
                @foreach($departments as $dept)
                    <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 text-teal-400 flex items-center justify-center text-xs">
                                <i class="fa-solid {{ $dept->icon ?? 'fa-stethoscope' }}"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-slate-200">{{ $dept->name }}</h4>
                                <p class="text-[10px] text-slate-400">{{ $dept->description }}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded-full border border-teal-500/20">
                            {{ $dept->appointments_count }} Appts
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Low Stock Pharmacy Notice -->
        <div class="glass-card p-6 rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-amber-950/20 border-amber-500/20 space-y-3">
            <div class="flex items-center justify-between text-amber-400">
                <h4 class="font-bold text-xs flex items-center gap-2 uppercase tracking-wider">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Pharmacy Inventory Warning</span>
                </h4>
                <span class="text-xs font-black">{{ $stats['low_stock_medicines'] }} Low Stock</span>
            </div>
            <p class="text-xs text-slate-300">Medicines with stock quantity below threshold need urgent restock.</p>
            <a href="{{ route('pharmacy.index') }}" class="block w-full text-center py-2.5 rounded-xl bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-slate-950 font-bold text-xs transition-all border border-amber-500/20">
                Manage Pharmacy Inventory
            </a>
        </div>
    </div>

</div>
@endsection
