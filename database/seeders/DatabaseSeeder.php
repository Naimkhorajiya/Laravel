<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Department;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        $admin = User::create([
            'name' => 'Hospital Admin',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+91 98765 43210',
            'address' => 'MediCare Hospital Central Wing, Rajkot',
        ]);

        // 2. Create Pharmacist
        $pharmacist = User::create([
            'name' => 'Suresh Pharmacy Manager',
            'email' => 'pharmacy@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'pharmacist',
            'phone' => '+91 98765 11111',
            'address' => 'Pharmacy Division, Ground Floor',
        ]);

        // 3. Create Departments
        $cardio = Department::create(['name' => 'Cardiology', 'code' => 'CARD', 'description' => 'Heart & Cardiovascular Care', 'icon' => 'fa-heartbeat']);
        $neuro = Department::create(['name' => 'Neurology', 'code' => 'NEUR', 'description' => 'Brain & Nerve Care', 'icon' => 'fa-brain']);
        $pedia = Department::create(['name' => 'Pediatrics', 'code' => 'PED', 'description' => 'Child & Newborn Healthcare', 'icon' => 'fa-baby']);
        $ortho = Department::create(['name' => 'Orthopedics', 'code' => 'ORTH', 'description' => 'Bone & Joint Specialists', 'icon' => 'fa-bone']);
        $gen = Department::create(['name' => 'General Medicine', 'code' => 'GEN', 'description' => 'Primary Healthcare & Diagnostics', 'icon' => 'fa-stethoscope']);

        // 4. Create Doctors
        $drSharma = User::create([
            'name' => 'Dr. Rajesh Sharma',
            'email' => 'dr.sharma@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+91 98250 12345',
            'gender' => 'Male',
            'specialization' => 'Cardiology (MD, DM)',
            'consultation_fee' => 800.00,
            'address' => 'Doctor Quarters #A1',
        ]);

        $drPatel = User::create([
            'name' => 'Dr. Priya Patel',
            'email' => 'dr.patel@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+91 98250 54321',
            'gender' => 'Female',
            'specialization' => 'Pediatrics (MD)',
            'consultation_fee' => 600.00,
            'address' => 'Doctor Quarters #B4',
        ]);

        $drVerma = User::create([
            'name' => 'Dr. Amit Verma',
            'email' => 'dr.verma@hospital.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+91 98250 99999',
            'gender' => 'Male',
            'specialization' => 'Neurology (MS, MCh)',
            'consultation_fee' => 1000.00,
            'address' => 'Doctor Quarters #C2',
        ]);

        // 5. Create Patients
        $patient1 = User::create([
            'name' => 'Rahul Kumar',
            'email' => 'rahul@example.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+91 91234 56789',
            'gender' => 'Male',
            'dob' => '1992-05-14',
            'blood_group' => 'O+',
            'address' => '102 Green Park Avenue, Rajkot',
        ]);

        $patient2 = User::create([
            'name' => 'Ananya Roy',
            'email' => 'ananya@example.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+91 98888 77777',
            'gender' => 'Female',
            'dob' => '1998-11-20',
            'blood_group' => 'B+',
            'address' => '45 Sunrise Heights, Ahmedabad',
        ]);

        $patient3 = User::create([
            'name' => 'Vikram Singh',
            'email' => 'vikram@example.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'phone' => '+91 97777 66666',
            'gender' => 'Male',
            'dob' => '1985-03-30',
            'blood_group' => 'AB+',
            'address' => '88 Royal Enclave, Vadodara',
        ]);

        // 6. Create Medicines (Pharmacy)
        $m1 = Medicine::create([
            'name' => 'Paracetamol 650mg',
            'category' => 'Analgesic / Antipyretic',
            'brand' => 'Dolo 650',
            'stock_quantity' => 250,
            'unit_price' => 3.50,
            'expiry_date' => '2027-12-31',
            'description' => 'Fever and pain relief tablets',
        ]);

        $m2 = Medicine::create([
            'name' => 'Amoxicillin 500mg',
            'category' => 'Antibiotics',
            'brand' => 'Mox 500',
            'stock_quantity' => 120,
            'unit_price' => 12.00,
            'expiry_date' => '2026-10-15',
            'description' => 'Broad-spectrum antibiotic capsule',
        ]);

        $m3 = Medicine::create([
            'name' => 'Atorvastatin 10mg',
            'category' => 'Cardiovascular',
            'brand' => 'Lipitor',
            'stock_quantity' => 90,
            'unit_price' => 18.50,
            'expiry_date' => '2028-05-20',
            'description' => 'Cholesterol-lowering medication',
        ]);

        $m4 = Medicine::create([
            'name' => 'Pantoprazole 40mg',
            'category' => 'Gastroenterology',
            'brand' => 'Pan-40',
            'stock_quantity' => 180,
            'unit_price' => 9.00,
            'expiry_date' => '2027-08-10',
            'description' => 'Antacid and acid reflux relief',
        ]);

        // 7. Create Appointments
        $apt1 = Appointment::create([
            'appointment_number' => 'APT-' . rand(10000, 99999),
            'patient_id' => $patient1->id,
            'doctor_id' => $drSharma->id,
            'department_id' => $cardio->id,
            'appointment_date' => now()->addDays(1)->format('Y-m-d'),
            'appointment_time' => '10:30 AM',
            'status' => 'confirmed',
            'symptoms' => 'Chest discomfort and shortness of breath during morning walk.',
            'fee' => 800.00,
            'notes' => 'ECG and BP monitor requested.',
        ]);

        $apt2 = Appointment::create([
            'appointment_number' => 'APT-' . rand(10000, 99999),
            'patient_id' => $patient2->id,
            'doctor_id' => $drPatel->id,
            'department_id' => $pedia->id,
            'appointment_date' => now()->format('Y-m-d'),
            'appointment_time' => '02:00 PM',
            'status' => 'completed',
            'symptoms' => 'Seasonal viral fever and throat irritation.',
            'fee' => 600.00,
            'notes' => 'Child given vaccination advice.',
        ]);

        $apt3 = Appointment::create([
            'appointment_number' => 'APT-' . rand(10000, 99999),
            'patient_id' => $patient3->id,
            'doctor_id' => $drVerma->id,
            'department_id' => $neuro->id,
            'appointment_date' => now()->addDays(3)->format('Y-m-d'),
            'appointment_time' => '11:15 AM',
            'status' => 'pending',
            'symptoms' => 'Chronic migraine headaches and light sensitivity.',
            'fee' => 1000.00,
            'notes' => 'Initial consultation appointment.',
        ]);

        // 8. Create Prescriptions & Items
        $pres1 = Prescription::create([
            'prescription_number' => 'RX-' . rand(10000, 99999),
            'appointment_id' => $apt2->id,
            'patient_id' => $patient2->id,
            'doctor_id' => $drPatel->id,
            'diagnosis' => 'Acute Upper Respiratory Tract Infection (URTI)',
            'symptoms' => 'Fever (101 F), sore throat, mild cough.',
            'notes' => 'Drink warm water, take rest for 3 days.',
        ]);

        PrescriptionItem::create([
            'prescription_id' => $pres1->id,
            'medicine_name' => 'Paracetamol 650mg',
            'dosage' => '1 Tablet',
            'frequency' => '1-0-1 (After Food)',
            'duration_days' => 5,
            'instructions' => 'Take when fever exceeds 100 F',
        ]);

        PrescriptionItem::create([
            'prescription_id' => $pres1->id,
            'medicine_name' => 'Amoxicillin 500mg',
            'dosage' => '1 Capsule',
            'frequency' => '1-0-1 (After Food)',
            'duration_days' => 5,
            'instructions' => 'Complete full 5-day course',
        ]);

        // 9. Create Medical Records
        MedicalRecord::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $drSharma->id,
            'title' => 'Treadmill Cardiac Stress Test & Echo Report',
            'type' => 'lab_report',
            'description' => 'Normal sinus rhythm. Mild wall motion abnormality noted on exertion.',
            'record_date' => now()->subDays(10)->format('Y-m-d'),
        ]);

        MedicalRecord::create([
            'patient_id' => $patient2->id,
            'doctor_id' => $drPatel->id,
            'title' => 'Blood Count (CBC) & Dengue NS1 Panel',
            'type' => 'lab_report',
            'description' => 'Platelet count normal (240,000/mcL). Dengue NS1 Antigen Negative.',
            'record_date' => now()->subDays(2)->format('Y-m-d'),
        ]);

        // 10. Create Bills / Invoices
        Bill::create([
            'invoice_number' => 'INV-' . rand(10000, 99999),
            'patient_id' => $patient2->id,
            'appointment_id' => $apt2->id,
            'consultation_fee' => 600.00,
            'medicine_fee' => 155.00,
            'other_charges' => 50.00,
            'tax' => 30.00,
            'total_amount' => 835.00,
            'status' => 'paid',
            'payment_method' => 'UPI / GPay',
            'due_date' => now()->format('Y-m-d'),
        ]);

        Bill::create([
            'invoice_number' => 'INV-' . rand(10000, 99999),
            'patient_id' => $patient1->id,
            'appointment_id' => $apt1->id,
            'consultation_fee' => 800.00,
            'medicine_fee' => 0.00,
            'other_charges' => 100.00,
            'tax' => 45.00,
            'total_amount' => 945.00,
            'status' => 'unpaid',
            'payment_method' => null,
            'due_date' => now()->addDays(2)->format('Y-m-d'),
        ]);
    }
}
