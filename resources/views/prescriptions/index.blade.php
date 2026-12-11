@extends('layouts.app')

@section('title', 'Prescriptions - MediCare')
@section('header_title', 'Prescriptions & Medication Orders')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Digital Prescriptions Directory</h3>
            <p class="text-xs text-slate-400">Doctor prescriptions, dosage instructions, and patient treatment plans</p>
        </div>

        <a href="{{ route('prescriptions.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
            <i class="fa-solid fa-file-signature"></i>
            <span>Create New Prescription</span>
        </a>
    </div>

    <!-- Prescriptions Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Rx Number & Date</th>
                        <th class="p-4">Patient Name</th>
                        <th class="p-4">Doctor</th>
                        <th class="p-4">Diagnosis</th>
                        <th class="p-4 text-center">Items Prescribed</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($prescriptions as $rx)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <span class="text-[10px] font-mono font-bold text-teal-400 bg-teal-500/10 px-2 py-0.5 rounded border border-teal-500/20">{{ $rx->prescription_number }}</span>
                                <p class="text-[11px] text-slate-400 mt-1">{{ \Carbon\Carbon::parse($rx->created_at)->format('M d, Y') }}</p>
                            </td>

                            <td class="p-4">
                                <h4 class="font-bold text-white text-sm">{{ $rx->patient->name ?? 'Patient' }}</h4>
                                <p class="text-[11px] text-slate-400">{{ $rx->patient->email ?? '' }}</p>
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-slate-200">{{ $rx->doctor->name ?? 'Doctor' }}</p>
                                <span class="text-[11px] text-teal-400">{{ $rx->doctor->specialization ?? 'Specialist' }}</span>
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-slate-200 max-w-xs truncate" title="{{ $rx->diagnosis }}">{{ $rx->diagnosis }}</p>
                                <p class="text-[11px] text-slate-400 truncate max-w-xs">{{ Str::limit($rx->symptoms ?? 'N/A', 30) }}</p>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-800 text-teal-300 border border-slate-700">
                                    {{ $rx->items->count() }} Medicines
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('prescriptions.show', $rx) }}" class="px-3 py-1.5 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-[11px] transition-all inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-print"></i> Print Rx
                                    </a>

                                    <form action="{{ route('prescriptions.destroy', $rx) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this prescription?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Prescription">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">No prescriptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($prescriptions->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $prescriptions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
