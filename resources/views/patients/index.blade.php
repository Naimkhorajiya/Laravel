@extends('layouts.app')

@section('title', 'Patients & EHR - MediCare')
@section('header_title', 'Patient Directory & Electronic Health Records')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Registered Hospital Patients</h3>
            <p class="text-xs text-slate-400">Electronic Health Records, Medical History, Prescriptions & Bills</p>
        </div>

        <button onclick="document.getElementById('addPatientModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
            <i class="fa-solid fa-user-plus"></i>
            <span>Register New Patient</span>
        </button>
    </div>

    <!-- Patients Data Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Patient Name & ID</th>
                        <th class="p-4">Contact & Email</th>
                        <th class="p-4">Gender & DOB</th>
                        <th class="p-4">Blood Group</th>
                        <th class="p-4 text-right">EHR Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-xs">
                    @forelse($patients as $patient)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 text-teal-400 font-bold flex items-center justify-center text-sm">
                                        {{ strtoupper(substr($patient->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-white text-sm">{{ $patient->name }}</h4>
                                        <span class="text-[10px] text-slate-400 font-mono">PAT-{{ 1000 + $patient->id }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4">
                                <p class="text-slate-200 font-medium">{{ $patient->phone ?? 'No Phone' }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $patient->email }}</p>
                            </td>

                            <td class="p-4">
                                <p class="text-slate-200">{{ $patient->gender ?? 'N/A' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('M d, Y') : 'N/A' }}</p>
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                    <i class="fa-solid fa-droplet text-[9px] mr-1"></i> {{ $patient->blood_group ?? 'O+' }}
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('patients.show', $patient) }}" class="px-3 py-1.5 rounded-lg bg-teal-500/15 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-[11px] transition-all inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-folder-medical"></i> View EHR
                                    </a>

                                    <form action="{{ route('patients.destroy', $patient) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this patient record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-[11px] transition-all" title="Delete Patient Record">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-500">No registered patients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Patient Modal -->
<div id="addPatientModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-user-injured text-teal-400"></i>
                <span>Register New Patient</span>
            </h3>
            <button onclick="document.getElementById('addPatientModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('patients.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Patient Full Name *</label>
                <input type="text" name="name" placeholder="John Doe" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" placeholder="patient@example.com" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Phone Number *</label>
                    <input type="text" name="phone" placeholder="+91 98765 43210" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Gender</label>
                    <select name="gender" class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Blood Group</label>
                    <select name="blood_group" class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                        <option value="O+">O+</option>
                        <option value="A+">A+</option>
                        <option value="B+">B+</option>
                        <option value="AB+">AB+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Date of Birth</label>
                    <input type="date" name="dob" class="w-full px-3 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Residential Address</label>
                <textarea name="address" rows="2" placeholder="Full residential street address..." class="w-full px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addPatientModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-900 text-slate-300 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold">Register Patient</button>
            </div>
        </form>
    </div>
</div>
@endsection
