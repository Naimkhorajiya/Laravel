@extends('layouts.app')

@section('title', 'Book Appointment - MediCare')
@section('header_title', 'Schedule Patient Consultation')

@section('content')
<div class="max-w-2xl mx-auto glass-card p-8 rounded-3xl space-y-6">

    <div class="border-b border-slate-800 pb-4">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <i class="fa-solid fa-calendar-plus text-teal-400"></i>
            <span>New Appointment Request</span>
        </h3>
        <p class="text-xs text-slate-400">Select doctor, department, date and symptoms to book an appointment.</p>
    </div>

    <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5 text-xs">
        @csrf

        @if(!auth()->user()->isPatient())
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Select Patient *</label>
                <select name="patient_id" required class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    <option value="">-- Choose Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->phone ?? $patient->email }})</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Department</label>
                <select name="department_id" class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Select Specialist Doctor *</label>
                <select name="doctor_id" required class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    <option value="">-- Select Doctor --</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization }}) - ₹{{ $doctor->consultation_fee }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Appointment Date *</label>
                <input type="date" name="appointment_date" value="{{ date('Y-m-d') }}" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
            </div>

            <div>
                <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Time Slot *</label>
                <select name="appointment_time" required class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500">
                    <option value="09:00 AM">09:00 AM - Morning Slot</option>
                    <option value="10:30 AM" selected>10:30 AM - Morning Slot</option>
                    <option value="11:45 AM">11:45 AM - Morning Slot</option>
                    <option value="02:00 PM">02:00 PM - Afternoon Slot</option>
                    <option value="04:30 PM">04:30 PM - Evening Slot</option>
                    <option value="06:00 PM">06:00 PM - Evening Slot</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Reason for Visit / Symptoms</label>
            <textarea name="symptoms" rows="3" placeholder="Describe symptoms or reasons for appointment..." class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500 placeholder-slate-600"></textarea>
        </div>

        <div>
            <label class="block font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Special Instructions / Doctor Notes</label>
            <textarea name="notes" rows="2" placeholder="Any allergy warnings or special requests..." class="w-full px-4 py-3 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 focus:outline-none focus:border-teal-500 placeholder-slate-600"></textarea>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
            <a href="{{ route('appointments.index') }}" class="px-5 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition-all">Cancel</a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-xs shadow-lg shadow-teal-500/25 transition-all">
                Confirm Booking
            </button>
        </div>
    </form>

</div>
@endsection
