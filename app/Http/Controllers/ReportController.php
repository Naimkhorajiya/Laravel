<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Department;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $revenueTotal = Bill::where('status', 'paid')->sum('total_amount');
        $unpaidTotal = Bill::where('status', 'unpaid')->sum('total_amount');
        
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $doctors = User::where('role', 'doctor')->withCount('doctorAppointments')->get();
        $departments = Department::withCount('appointments')->get();
        $medicines = Medicine::orderBy('stock_quantity', 'asc')->get();

        return view('reports.index', compact(
            'revenueTotal',
            'unpaidTotal',
            'totalAppointments',
            'completedAppointments',
            'pendingAppointments',
            'cancelledAppointments',
            'doctors',
            'departments',
            'medicines'
        ));
    }
}
