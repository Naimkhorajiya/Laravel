<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Department;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_patients' => User::where('role', 'patient')->count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'total_revenue' => Bill::where('status', 'paid')->sum('total_amount'),
            'total_medicines' => Medicine::count(),
            'low_stock_medicines' => Medicine::where('stock_quantity', '<=', 100)->count(),
            'total_prescriptions' => Prescription::count(),
        ];

        // Specific data based on logged in user role
        $recentAppointments = match ($user->role) {
            'doctor' => Appointment::with(['patient', 'department'])->where('doctor_id', $user->id)->latest()->take(5)->get(),
            'patient' => Appointment::with(['doctor', 'department'])->where('patient_id', $user->id)->latest()->take(5)->get(),
            default => Appointment::with(['patient', 'doctor', 'department'])->latest()->take(6)->get(),
        };

        $recentPrescriptions = match ($user->role) {
            'doctor' => Prescription::with(['patient'])->where('doctor_id', $user->id)->latest()->take(5)->get(),
            'patient' => Prescription::with(['doctor', 'items'])->where('patient_id', $user->id)->latest()->take(5)->get(),
            default => Prescription::with(['doctor', 'patient'])->latest()->take(5)->get(),
        };

        $departments = Department::withCount('appointments')->get();
        $doctors = User::where('role', 'doctor')->take(4)->get();

        return view('dashboard', compact('stats', 'recentAppointments', 'recentPrescriptions', 'departments', 'doctors'));
    }
}
