@extends('layouts.app')

@section('title', 'Doctors Roster - MediCare')
@section('header_title', 'Doctor Directory & Specialists')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-white">Hospital Specialist Doctors</h3>
            <p class="text-xs text-slate-400">Cardiology, Neurology, Pediatrics, Orthopedics & General Medicine</p>
        </div>

        @if(auth()->user()->isAdmin())
            <button onclick="document.getElementById('addDoctorModal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
                <i class="fa-solid fa-user-plus"></i>
                <span>Register New Doctor</span>
            </button>
        @endif
    </div>

    <!-- Doctors Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($doctors as $doctor)
            <div class="glass-card p-6 rounded-2xl space-y-4 hover:border-teal-500/40 transition-all group">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-slate-800 to-slate-900 border border-slate-700 text-teal-400 font-black text-xl flex items-center justify-center group-hover:scale-105 transition-all">
                            <i class="fa-solid fa-user-md"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base group-hover:text-teal-400 transition-colors">{{ $doctor->name }}</h4>
                            <p class="text-xs text-teal-400 font-medium">{{ $doctor->specialization }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 text-xs border-t border-b border-slate-800/80 py-3 text-slate-300">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400"><i class="fa-solid fa-envelope w-4"></i> Email:</span>
                        <span class="font-mono text-slate-200">{{ $doctor->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400"><i class="fa-solid fa-phone w-4"></i> Phone:</span>
                        <span class="font-medium text-slate-200">{{ $doctor->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400"><i class="fa-solid fa-indian-rupee-sign w-4"></i> Consultation Fee:</span>
                        <span class="font-bold text-emerald-400">₹{{ number_format($doctor->consultation_fee, 2) }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Available Today</span>
                    
                    <div class="flex items-center gap-2">
                        <a href="{{ route('appointments.create') }}" class="px-3 py-1.5 rounded-lg bg-teal-500/10 hover:bg-teal-500 text-teal-400 hover:text-slate-950 font-bold text-xs transition-all">
                            Book Visit
                        </a>

                        @if(auth()->user()->isAdmin())
                            <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this doctor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500 text-rose-400 hover:text-white font-bold text-xs transition-all" title="Remove Doctor">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Add Doctor Modal -->
<div id="addDoctorModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
    <div class="glass-card w-full max-w-lg p-6 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-user-md text-teal-400"></i>
                <span>Register Specialist Doctor</span>
            </h3>
            <button onclick="document.getElementById('addDoctorModal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('doctors.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Full Doctor Name *</label>
                <input type="text" name="name" placeholder="Dr. First Last" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" placeholder="doctor@hospital.com" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Phone Number *</label>
                    <input type="text" name="phone" placeholder="+91 98765 00000" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Specialization *</label>
                    <input type="text" name="specialization" placeholder="Cardiology (MD)" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1">Consultation Fee (₹) *</label>
                    <input type="number" name="consultation_fee" value="750" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addDoctorModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-900 text-slate-300 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold">Register Doctor</button>
            </div>
        </form>
    </div>
</div>
@endsection
