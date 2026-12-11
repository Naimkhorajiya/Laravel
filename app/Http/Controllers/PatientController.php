<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = User::where('role', 'patient')->latest()->paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function show(User $patient)
    {
        if (!$patient->isPatient()) {
            abort(404);
        }

        $patient->load(['patientAppointments.doctor', 'patientPrescriptions.doctor', 'medicalRecords.doctor', 'bills']);
        return view('patients.show', compact('patient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string',
            'blood_group' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => $validated['phone'],
            'dob' => $validated['dob'] ?? null,
            'gender' => $validated['gender'] ?? 'Male',
            'blood_group' => $validated['blood_group'] ?? 'O+',
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    public function destroy(User $patient)
    {
        if (! $patient->isPatient()) {
            abort(404);
        }

        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient record deleted successfully.');
    }
}
