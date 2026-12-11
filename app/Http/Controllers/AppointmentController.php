<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Appointment::with(['patient', 'doctor', 'department']);

        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } elseif ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->latest()->paginate(10);
        $doctors = User::where('role', 'doctor')->get();
        $patients = User::where('role', 'patient')->get();
        $departments = Department::all();

        return view('appointments.index', compact('appointments', 'doctors', 'patients', 'departments'));
    }

    public function create()
    {
        $doctors = User::where('role', 'doctor')->get();
        $patients = User::where('role', 'patient')->get();
        $departments = Department::all();

        return view('appointments.create', compact('doctors', 'patients', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|string',
            'symptoms' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $doctor = User::findOrFail($validated['doctor_id']);
        $patientId = Auth::user()->isPatient() ? Auth::id() : ($validated['patient_id'] ?? Auth::id());

        $appointment = Appointment::create([
            'appointment_number' => 'APT-' . rand(10000, 99999),
            'patient_id' => $patientId,
            'doctor_id' => $doctor->id,
            'department_id' => $validated['department_id'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pending',
            'symptoms' => $validated['symptoms'] ?? null,
            'fee' => $doctor->consultation_fee ?? 500.00,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Auto-create unpaid Bill for the appointment consultation fee
        Bill::create([
            'invoice_number' => 'INV-' . rand(10000, 99999),
            'patient_id' => $patientId,
            'appointment_id' => $appointment->id,
            'consultation_fee' => $appointment->fee,
            'medicine_fee' => 0.00,
            'other_charges' => 50.00,
            'tax' => round($appointment->fee * 0.05, 2),
            'total_amount' => $appointment->fee + 50.00 + round($appointment->fee * 0.05, 2),
            'status' => 'unpaid',
            'due_date' => $appointment->appointment_date,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully! Appointment No: ' . $appointment->appointment_number);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Appointment status updated to ' . ucfirst($validated['status']));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }
}
