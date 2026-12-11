@extends('layouts.app')

@section('title', 'Appointments - MediCare')
@section('header_title', 'Appointment Management & Schedules')

@section('content')
<div class="space-y-6">

    <!-- Top Header Toolbar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Patient Appointments Roster</h3>
            <p class="text-xs text-slate-400">View, schedule, and update status for patient consultations</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
                <i class="fa-solid fa-calendar-plus"></i>
                <span>Book New Appointment</span>
            </a>
        </div>
    </div>

    <!-- Status Filters -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('appointments.index') }}" class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ !request('status') ? 'bg-teal-500 text-slate-950' : 'bg-slate-900 text-slate-400 border border-slate-800 hover:text-white' }}">All Appointments</a>
        <a href="{{ route('appointments.index', ['status' => 'pending']) }}" class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950' : 'bg-slate-900 text-slate-400 border border-slate-800 hover:text-white' }}">Pending</a>
        <a href="{{ route('appointments.index', ['status' => 'confirmed']) }}" class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'confirmed' ? 'bg-emerald-500 text-slate-950' : 'bg-slate-900 text-slate-400 border border-slate-800 hover:text-white' }}">Confirmed</a>
        <a href="{{ route('appointments.index', ['status' => 'completed']) }}" class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'completed' ? 'bg-cyan-500 text-slate-950' : 'bg-slate-900 text-slate-400 border border-slate-800 hover:text-white' }}">Completed</a>
        <a href="{{ route('appointments.index', ['status' => 'cancelled']) }}" class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'cancelled' ? 'bg-rose-500 text-slate-950' : 'bg-slate-900 text-slate-400 border border-slate-800 hover:text-white' }}">Cancelled</a>
    </div>

    <!-- Appointments Data Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Appt No & Patient</th>
                        <th class="p-4">Doctor & Department</th>
                        <th class="p-4">Date & Time</th>
                        <th class="p-4">Fee & Symptoms</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($appointments as $apt)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <span class="text-[10px] font-mono font-bold text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded border border-teal-500/20">{{ $apt->appointment_number }}</span>
                                <h4 class="font-bold text-white text-sm mt-1">{{ $apt->patient->name ?? 'Unknown Patient' }}</h4>
                                <p class="text-[11px] text-slate-400">{{ $apt->patient->phone ?? 'No phone' }}</p>
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-slate-200">{{ $apt->doctor->name ?? 'Unassigned' }}</p>
                                <p class="text-[11px] text-teal-400">{{ $apt->department->name ?? 'General Care' }}</p>
                            </td>

                            <td class="p-4">
                                <p class="font-medium text-slate-200">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('D, M d, Y') }}</p>
                                <span class="text-[11px] text-slate-400"><i class="fa-regular fa-clock"></i> {{ $apt->appointment_time }}</span>
                            </td>

                            <td class="p-4">
                                <p class="font-bold text-emerald-400">₹{{ number_format($apt->fee, 2) }}</p>
                                <p class="text-[11px] text-slate-400 truncate max-w-xs" title="{{ $apt->symptoms }}">{{ Str::limit($apt->symptoms ?? 'No symptoms noted', 30) }}</p>
                            </td>

                            <td class="p-4">
                                @if($apt->status === 'confirmed')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Confirmed</span>
                                @elseif($apt->status === 'completed')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">Completed</span>
                                @elseif($apt->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">Cancelled</span>
                                @endif
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Status Changer Form -->
                                    <form action="{{ route('appointments.update-status', $apt) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($apt->status === 'pending')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-500/15 hover:bg-emerald-500 text-emerald-400 hover:text-slate-950 font-bold text-[11px] transition-all" title="Approve Appointment">
                                                Confirm
                                            </button>
                                        @elseif($apt->status === 'confirmed')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-cyan-500/15 hover:bg-cyan-500 text-cyan-400 hover:text-slate-950 font-bold text-[11px] transition-all" title="Mark Completed">
                                                Complete
                                            </button>
                                        @endif
                                    </form>

                                    <a href="{{ route('prescriptions.create', ['appointment_id' => $apt->id]) }}" class="px-2.5 py-1.5 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-[11px] transition-all">
                                        <i class="fa-solid fa-file-signature"></i> Prescribe
                                    </a>

                                    <form action="{{ route('appointments.destroy', $apt) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Appointment">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                <i class="fa-solid fa-calendar-xmark text-3xl mb-2"></i>
                                <p>No appointments match the selected criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($appointments->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
