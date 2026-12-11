@extends('layouts.app')

@section('title', 'Medical Records - MediCare')
@section('header_title', 'Diagnostic Records & Lab Reports')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Diagnostic & Health Records Repository</h3>
            <p class="text-xs text-slate-400">Lab reports, ECG, X-Ray, diagnostic summaries and patient health logs</p>
        </div>

        <button onclick="document.getElementById('addRecordModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
            <i class="fa-solid fa-folder-plus"></i>
            <span>Log Diagnostic Record</span>
        </button>
    </div>

    <!-- Records Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Report Title & Type</th>
                        <th class="p-4">Patient</th>
                        <th class="p-4">Attending Doctor</th>
                        <th class="p-4">Record Summary</th>
                        <th class="p-4">Record Date</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($records as $rec)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <h4 class="font-bold text-white text-sm">{{ $rec->title }}</h4>
                                <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold bg-teal-500/10 text-teal-300 border border-teal-500/20 mt-1 inline-block">
                                    {{ $rec->type }}
                                </span>
                            </td>

                            <td class="p-4">
                                <p class="font-semibold text-slate-200">{{ $rec->patient->name ?? 'Patient' }}</p>
                                <p class="text-[11px] text-slate-400">PAT-{{ 1000 + $rec->patient_id }}</p>
                            </td>

                            <td class="p-4 text-slate-300">
                                {{ $rec->doctor->name ?? 'General Practitioner' }}
                            </td>

                            <td class="p-4">
                                <p class="text-slate-300 max-w-sm truncate" title="{{ $rec->description }}">{{ $rec->description }}</p>
                            </td>

                            <td class="p-4 font-medium text-slate-400">
                                {{ \Carbon\Carbon::parse($rec->record_date)->format('M d, Y') }}
                            </td>

                            <td class="p-4 text-right">
                                <form action="{{ route('medical-records.destroy', $rec) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this medical record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Medical Record">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-500">No medical diagnostic records logged yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $records->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Add Record Modal -->
<div id="addRecordModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-folder-plus text-teal-400"></i>
                <span>Log Medical Record / Lab Test</span>
            </h3>
            <button onclick="document.getElementById('addRecordModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('medical-records.store') }}" method="POST" class="space-y-4 text-xs">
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
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Record Title *</label>
                    <input type="text" name="title" placeholder="e.g. ECG & Echo Test" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Record Category *</label>
                    <select name="type" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
                        <option value="lab_report">Lab Report</option>
                        <option value="diagnosis">Diagnosis Summary</option>
                        <option value="xray">X-Ray / MRI Scan</option>
                        <option value="general">General Note</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Record Date *</label>
                <input type="date" name="record_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100">
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Clinical Findings & Remarks</label>
                <textarea name="description" rows="3" placeholder="Enter findings, values, conclusions..." class="w-full px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-slate-100"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addRecordModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-900 text-slate-300 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-teal-500 text-slate-950 font-bold">Save Medical Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
