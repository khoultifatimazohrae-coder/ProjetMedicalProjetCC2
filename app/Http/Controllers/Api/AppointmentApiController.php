<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Appointment::with(['patient:id,name,email', 'doctor:id,name,email', 'service'])->latest('scheduled_at')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['nullable', 'in:pending,confirmed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment = Appointment::create($data + ['status' => $data['status'] ?? 'pending']);
        $appointment->load(['patient', 'doctor', 'service']);

        Mail::to($appointment->patient->email)->send(new AppointmentConfirmed($appointment));

        return response()->json($appointment, 201);
    }
}
