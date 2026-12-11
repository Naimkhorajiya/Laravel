<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = User::where('role', 'doctor')->latest()->paginate(12);
        $departments = Department::all();
        return view('doctors.index', compact('doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'specialization' => 'required|string|max:255',
            'consultation_fee' => 'required|numeric|min:0',
            'gender' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => $validated['phone'],
            'specialization' => $validated['specialization'],
            'consultation_fee' => $validated['consultation_fee'],
            'gender' => $validated['gender'] ?? 'Male',
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor registered successfully! Default password is "password".');
    }

    public function destroy(User $doctor)
    {
        if (! $doctor->isDoctor()) {
            abort(404);
        }

        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor record removed successfully.');
    }
}
