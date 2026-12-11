<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Prescription::with(['patient', 'doctor', 'items']);

        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } elseif ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        $prescriptions = $query->latest()->paginate(10);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request)
    {
        $appointmentId = $request->query('appointment_id');
        $appointment = $appointmentId ? Appointment::with(['patient', 'doctor'])->find($appointmentId) : null;
        $patients = User::where('role', 'patient')->get();
        $doctors = User::where('role', 'doctor')->get();
        $medicines = Medicine::all();

        return view('prescriptions.create', compact('appointment', 'patients', 'doctors', 'medicines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'required|string',
            'symptoms' => 'nullable|string',
            'notes' => 'nullable|string',
            'medicines' => 'required|array|min:1',
            'medicines.*.name' => 'required|string',
            'medicines.*.dosage' => 'required|string',
            'medicines.*.frequency' => 'required|string',
            'medicines.*.duration_days' => 'required|numeric|min:1',
            'medicines.*.instructions' => 'nullable|string',
        ]);

        $prescription = Prescription::create([
            'prescription_number' => 'RX-' . rand(10000, 99999),
            'appointment_id' => $validated['appointment_id'] ?? null,
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'diagnosis' => $validated['diagnosis'],
            'symptoms' => $validated['symptoms'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['medicines'] as $item) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medicine_name' => $item['name'],
                'dosage' => $item['dosage'],
                'frequency' => $item['frequency'],
                'duration_days' => $item['duration_days'],
                'instructions' => $item['instructions'] ?? null,
            ]);
        }

        if ($validated['appointment_id']) {
            Appointment::where('id', $validated['appointment_id'])->update(['status' => 'completed']);
        }

        return redirect()->route('prescriptions.show', $prescription)->with('success', 'Prescription generated successfully!');
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor', 'items', 'appointment']);
        return view('prescriptions.show', compact('prescription'));
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', 'Prescription deleted successfully.');
    }
}
