<?php

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login page loads successfully', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

test('quick login as admin works and redirects to dashboard', function () {
    $this->seed();
    $response = $this->get(route('login.quick', 'admin'));
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
});

test('authenticated user can view appointments and dashboard', function () {
    $this->seed();
    $user = User::where('role', 'admin')->first();

    $response = $this->actingAs($user)->get(route('dashboard'));
    $response->assertStatus(200);

    $response = $this->actingAs($user)->get(route('appointments.index'));
    $response->assertStatus(200);
});

test('authenticated admin can delete an appointment', function () {
    $this->seed();
    $admin = User::where('role', 'admin')->first();
    $appointment = Appointment::first();

    $response = $this->actingAs($admin)->delete(route('appointments.destroy', $appointment));
    $response->assertRedirect(route('appointments.index'));
    $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
});

test('authenticated admin can delete a medicine from stock', function () {
    $this->seed();
    $admin = User::where('role', 'admin')->first();
    $medicine = Medicine::first();

    $response = $this->actingAs($admin)->delete(route('pharmacy.destroy', $medicine));
    $response->assertRedirect(route('pharmacy.index'));
    $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
});

test('authenticated admin can delete a bill invoice', function () {
    $this->seed();
    $admin = User::where('role', 'admin')->first();
    $bill = Bill::first();

    $response = $this->actingAs($admin)->delete(route('billing.destroy', $bill));
    $response->assertRedirect(route('billing.index'));
    $this->assertDatabaseMissing('bills', ['id' => $bill->id]);
});
