@extends('layouts.app')

@section('title', 'Patient EHR - ' . $patient->name)
@section('header_title', 'Electronic Health Record (EHR)')

@section('content')
<div class="space-y-6">

    <!-- Patient Header Profile Banner -->
    <div class="glass-card p-6 rounded-3xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border-l-4 border-l-teal-500">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-teal-500 to-emerald-400 text-slate-950 font-black text-2xl flex items-center justify-center shadow-lg shadow-teal-500/20">
                {{ strtoupper(substr($patient->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-bold text-white">{{ $patient->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-slate-800 text-teal-400 border border-slate-700">PAT-{{ 1000 + $patient->id }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-400 mt-1">
                    <span><i class="fa-solid fa-phone text-teal-400 mr-1"></i> {{ $patient->phone ?? 'N/A' }}</span>
                    <span><i class="fa-solid fa-envelope text-teal-400 mr-1"></i> {{ $patient->email }}</span>
                    <span><i class="fa-solid fa-droplet text-rose-400 mr-1"></i> Blood: <strong class="text-slate-200">{{ $patient->blood_group ?? 'O+' }}</strong></span>
                    <span><i class="fa-solid fa-cake-candles text-amber-400 mr-1"></i> DOB: {{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('M d, Y') : 'N/A' }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.create') }}" class="px-4 py-2 rounded-xl bg-teal-500/10 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-xs transition-all border border-teal-500/20">
                <i class="fa-solid fa-calendar-plus mr-1"></i> New Appt
            </a>
            <a href="{{ route('prescriptions.create') }}" class="px-4 py-2 rounded-xl bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-slate-950 font-bold text-xs transition-all border border-emerald-500/20">
                <i class="fa-solid fa-file-signature mr-1"></i> Write Rx
            </a>
        </div>
    </div>

    <!-- EHR Sections Tabs Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Medical Timeline & Records -->
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-notes-medical text-teal-400"></i>
                    <span>Medical History & Test Reports</span>
                </span>
                <span class="text-xs text-teal-400 font-mono">{{ $patient->medicalRecords->count() }} Records</span>
            </h3>

            <div class="space-y-3">
                @forelse($patient->medicalRecords as $record)
                    <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800/80 space-y-1">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-slate-200 text-xs">{{ $record->title }}</h4>
                            <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold bg-slate-800 text-teal-300 border border-slate-700">{{ $record->type }}</span>
                        </div>
                        <p class="text-xs text-slate-400">{{ $record->description }}</p>
                        <p class="text-[10px] text-slate-500 mt-2">
                            <i class="fa-regular fa-clock mr-1"></i> Record Date: {{ \Carbon\Carbon::parse($record->record_date)->format('M d, Y') }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">No diagnostic medical records logged yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Prescriptions Issued -->
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-base font-bold text-white flex items-center justify-between border-b border-slate-800 pb-3">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-file-prescription text-emerald-400"></i>
                    <span>Prescriptions History</span>
                </span>
                <span class="text-xs text-emerald-400 font-mono">{{ $patient->patientPrescriptions->count() }} Issued</span>
            </h3>

            <div class="space-y-3">
                @forelse($patient->patientPrescriptions as $rx)
                    <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded">{{ $rx->prescription_number }}</span>
                            <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($rx->created_at)->format('M d, Y') }}</span>
                        </div>
                        <p class="text-xs font-semibold text-slate-200">Diagnosis: {{ $rx->diagnosis }}</p>
                        <p class="text-[11px] text-slate-400">Doctor: {{ $rx->doctor->name ?? 'Specialist' }}</p>
                        
                        <div class="pt-2 flex justify-end">
                            <a href="{{ route('prescriptions.show', $rx) }}" class="text-[11px] font-bold text-teal-400 hover:underline">
                                View Full Printable Rx <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">No prescriptions issued yet.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Appointment History Table -->
    <div class="glass-card p-6 rounded-2xl space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
            <i class="fa-solid fa-calendar-check text-cyan-400"></i>
            <span>Consultation & Appointment History</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 border-b border-slate-800">
                        <th class="pb-3">Appt No</th>
                        <th class="pb-3">Doctor</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Symptoms</th>
                        <th class="pb-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($patient->patientAppointments as $apt)
                        <tr>
                            <td class="py-3 font-mono text-teal-400 font-semibold">{{ $apt->appointment_number }}</td>
                            <td class="py-3 text-slate-200">{{ $apt->doctor->name ?? 'Doctor' }}</td>
                            <td class="py-3 text-slate-300">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}</td>
                            <td class="py-3 text-slate-400">{{ Str::limit($apt->symptoms ?? 'N/A', 35) }}</td>
                            <td class="py-3 text-right">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 text-teal-300 border border-slate-700 capitalize">{{ $apt->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-500">No past appointment history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
