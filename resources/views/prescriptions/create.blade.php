@extends('layouts.app')

@section('title', 'Create Prescription - MediCare')
@section('header_title', 'Doctor Digital Prescription Generator')

@section('content')
<div class="max-w-4xl mx-auto glass-card p-8 rounded-3xl space-y-6">

    <div class="border-b border-slate-800 pb-4 flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-file-signature text-teal-400"></i>
                <span>Issue New Prescription</span>
            </h3>
            <p class="text-xs text-slate-400">Specify diagnosis, symptoms, prescribed medicines, dosage, and intake instructions.</p>
        </div>
    </div>

    <form action="{{ route('prescriptions.store') }}" method="POST" class="space-y-6 text-xs">
        @csrf
        @if($appointment)
            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-900/60 p-4 rounded-2xl border border-slate-800">
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Select Patient *</label>
                <select name="patient_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    <option value="">-- Choose Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ ($appointment && $appointment->patient_id == $patient->id) ? 'selected' : '' }}>
                            {{ $patient->name }} (PAT-{{ 1000 + $patient->id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Attending Doctor *</label>
                <select name="doctor_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ auth()->user()->id == $doc->id ? 'selected' : '' }}>
                            {{ $doc->name }} ({{ $doc->specialization }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Clinical Diagnosis *</label>
                <input type="text" name="diagnosis" placeholder="e.g. Acute Viral Fever & URTI" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Observed Symptoms</label>
                <input type="text" name="symptoms" value="{{ $appointment->symptoms ?? '' }}" placeholder="e.g. High fever, chills, sore throat" class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
            </div>
        </div>

        <!-- Prescribed Medicines Section -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="font-bold text-sm text-teal-400 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-pills"></i> Prescribed Medicines List
                </h4>
                <button type="button" onclick="addMedicineRow()" class="px-3 py-1 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-xs transition-all">
                    <i class="fa-solid fa-plus"></i> Add Medicine Row
                </button>
            </div>

            <div id="medicineRows" class="space-y-3">
                <div class="medicine-row grid grid-cols-1 md:grid-cols-5 gap-2.5 p-3 rounded-xl bg-slate-900/80 border border-slate-800 items-end">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-semibold text-slate-400 mb-1">Medicine Name & Type</label>
                        <input type="text" name="medicines[0][name]" placeholder="e.g. Paracetamol 650mg" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 mb-1">Dosage</label>
                        <input type="text" name="medicines[0][dosage]" value="1 Tablet" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 mb-1">Frequency</label>
                        <select name="medicines[0][frequency]" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                            <option value="1-0-1 (After Food)">1-0-1 (Morning, Evening)</option>
                            <option value="1-1-1 (Three Times)">1-1-1 (Morning, Noon, Night)</option>
                            <option value="0-0-1 (Night Only)">0-0-1 (Night Only)</option>
                            <option value="1-0-0 (Morning SOS)">1-0-0 (Morning SOS)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-400 mb-1">Days</label>
                        <input type="number" name="medicines[0][duration_days]" value="5" min="1" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Doctor Advice & Special Instructions</label>
            <textarea name="notes" rows="3" placeholder="Rest, fluid intake, follow-up after 5 days..." class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500"></textarea>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
            <a href="{{ route('prescriptions.index') }}" class="px-5 py-3 rounded-xl bg-slate-900 text-slate-300 font-semibold text-xs">Cancel</a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs shadow-lg shadow-teal-500/25 transition-all">
                Save & View Printable Rx
            </button>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
    let rowIndex = 1;
    function addMedicineRow() {
        const container = document.getElementById('medicineRows');
        const div = document.createElement('div');
        div.className = 'medicine-row grid grid-cols-1 md:grid-cols-5 gap-2.5 p-3 rounded-xl bg-slate-900/80 border border-slate-800 items-end';
        div.innerHTML = `
            <div class="md:col-span-2">
                <label class="block text-[10px] font-semibold text-slate-400 mb-1">Medicine Name & Type</label>
                <input type="text" name="medicines[${rowIndex}][name]" placeholder="e.g. Amoxicillin 500mg" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-slate-400 mb-1">Dosage</label>
                <input type="text" name="medicines[${rowIndex}][dosage]" value="1 Capsule" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-slate-400 mb-1">Frequency</label>
                <select name="medicines[${rowIndex}][frequency]" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                    <option value="1-0-1 (After Food)">1-0-1 (Morning, Evening)</option>
                    <option value="1-1-1 (Three Times)">1-1-1 (Morning, Noon, Night)</option>
                    <option value="0-0-1 (Night Only)">0-0-1 (Night Only)</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <div class="flex-1">
                    <label class="block text-[10px] font-semibold text-slate-400 mb-1">Days</label>
                    <input type="number" name="medicines[${rowIndex}][duration_days]" value="5" min="1" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-slate-100 focus:border-teal-500">
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="p-2 text-rose-400 hover:text-rose-300">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        rowIndex++;
    }
</script>
@endsection
