<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Bill::with(['patient', 'appointment.doctor']);

        if ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        $bills = $query->latest()->paginate(10);
        $patients = User::where('role', 'patient')->get();

        return view('billing.index', compact('bills', 'patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'consultation_fee' => 'required|numeric|min:0',
            'medicine_fee' => 'nullable|numeric|min:0',
            'other_charges' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'required|in:unpaid,paid,cancelled',
            'payment_method' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $consultation = $validated['consultation_fee'] ?? 0;
        $medicine = $validated['medicine_fee'] ?? 0;
        $other = $validated['other_charges'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $total = $consultation + $medicine + $other + $tax;

        Bill::create([
            'invoice_number' => 'INV-' . rand(10000, 99999),
            'patient_id' => $validated['patient_id'],
            'appointment_id' => $validated['appointment_id'] ?? null,
            'consultation_fee' => $consultation,
            'medicine_fee' => $medicine,
            'other_charges' => $other,
            'tax' => $tax,
            'total_amount' => $total,
            'status' => $validated['status'],
            'payment_method' => $validated['payment_method'] ?? null,
            'due_date' => $validated['due_date'] ?? now()->format('Y-m-d'),
        ]);

        return redirect()->route('billing.index')->with('success', 'Billing Invoice generated successfully!');
    }

    public function show(Bill $bill)
    {
        $bill->load(['patient', 'appointment.doctor', 'appointment.department']);
        return view('billing.show', compact('bill'));
    }

    public function pay(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string',
        ]);

        $bill->update([
            'status' => 'paid',
            'payment_method' => $validated['payment_method'],
        ]);

        return redirect()->back()->with('success', 'Bill payment collected successfully!');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();

        return redirect()->route('billing.index')->with('success', 'Billing invoice deleted successfully.');
    }
}
