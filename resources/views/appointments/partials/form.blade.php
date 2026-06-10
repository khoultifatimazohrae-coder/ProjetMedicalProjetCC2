<form method="POST" action="{{ $action }}" class="form-grid">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label>{{ __('messages.patient') }}
        <select name="patient_id" required>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected(old('patient_id', $appointment?->patient_id) == $patient->id)>{{ $patient->name }}</option>
            @endforeach
        </select>
    </label>

    <label>{{ __('messages.doctor') }}
        <select name="doctor_id" required>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" @selected(old('doctor_id', $appointment?->doctor_id) == $doctor->id)>{{ $doctor->name }}</option>
            @endforeach
        </select>
    </label>

    <label>{{ __('messages.service') }}
        <select name="service_id" required>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected(old('service_id', $appointment?->service_id) == $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
    </label>

    <label>{{ __('messages.date') }}
        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $appointment?->scheduled_at?->format('Y-m-d\TH:i')) }}" required>
    </label>

    <label>{{ __('messages.status') }}
        <select name="status" required>
            @foreach (['pending', 'confirmed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(old('status', $appointment?->status ?? 'pending') === $status)>{{ __('messages.'.$status) }}</option>
            @endforeach
        </select>
    </label>

    <label class="full">{{ __('messages.notes') }}
        <textarea name="notes" rows="3">{{ old('notes', $appointment?->notes) }}</textarea>
    </label>

    <div class="modal-actions full">
        <button type="button" class="small-button" data-modal-close>{{ __('messages.close') }}</button>
        <button class="primary-button">{{ __('messages.save') }}</button>
    </div>
</form>
