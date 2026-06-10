<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $appointments = $this->appointmentQuery($request->string('q')->toString())->latest('scheduled_at')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('appointments.partials.rows', ['appointments' => $appointments])->render(),
                'count' => $appointments->count(),
            ]);
        }

        return view('appointments.index', [
            'appointments' => $appointments,
            'services' => Service::orderBy('name')->get(),
            'patients' => User::where('role', 'patient')->orderBy('name')->get(),
            'doctors' => User::where('role', 'doctor')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $appointment = Appointment::create($this->validated($request));
        $appointment->load(['patient', 'doctor', 'service']);

        Mail::to($appointment->patient->email)->send(new AppointmentConfirmed($appointment));

        return redirect()->route('appointments.index')->with('success', __('messages.appointment_created'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($this->validated($request));

        return redirect()->route('appointments.index')->with('success', __('messages.appointment_updated'));
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('appointments.index')->with('success', __('messages.appointment_cancelled'));
    }

    private function appointmentQuery(?string $search = null)
    {
        return Appointment::with(['patient', 'doctor', 'service'])
            ->when($search, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('status', 'like', "%{$search}%")
                        ->orWhereHas('patient', fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('doctor', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('service', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            });
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
