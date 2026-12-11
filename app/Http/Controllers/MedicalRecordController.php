<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = MedicalRecord::with(['patient', 'doctor']);

        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } elseif ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        $records = $query->latest()->paginate(10);
        $patients = User::where('role', 'patient')->get();
        $doctors = User::where('role', 'doctor')->get();

        return view('medical_records.index', compact('records', 'patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:lab_report,diagnosis,xray,prescription,general',
            'description' => 'nullable|string',
            'record_date' => 'required|date',
        ]);

        MedicalRecord::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'] ?? Auth::id(),
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'record_date' => $validated['record_date'],
        ]);

        return redirect()->route('medical-records.index')->with('success', 'Medical record added successfully!');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();

        return redirect()->route('medical-records.index')->with('success', 'Medical record deleted successfully.');
    }
}
