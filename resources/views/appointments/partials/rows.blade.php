@forelse ($appointments as $appointment)
    <tr>
        <td>
            <strong>{{ $appointment->patient->name }}</strong>
            <span>{{ $appointment->patient->email }}</span>
        </td>
        <td>{{ $appointment->doctor->name }}</td>
        <td>{{ $appointment->service->name }}</td>
        <td>{{ $appointment->scheduled_at->format('d/m/Y H:i') }}</td>
        <td><span class="status {{ $appointment->status }}">{{ __('messages.'.$appointment->status) }}</span></td>
        <td class="actions">
            <button class="small-button" data-modal-target="edit-modal-{{ $appointment->id }}">{{ __('messages.update') }}</button>
            <button class="danger-button" data-modal-target="cancel-modal-{{ $appointment->id }}">{{ __('messages.cancel') }}</button>
        </td>
    </tr>

    <tr class="modal-row">
        <td colspan="6">
            <div class="modal" id="edit-modal-{{ $appointment->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-head">
                        <h2>{{ __('messages.update') }}</h2>
                        <button class="icon-button" data-modal-close>&times;</button>
                    </div>
                    @include('appointments.partials.form', ['appointment' => $appointment, 'action' => route('appointments.update', $appointment), 'method' => 'PUT'])
                </div>
            </div>

            <div class="modal" id="cancel-modal-{{ $appointment->id }}" aria-hidden="true">
                <div class="modal-dialog compact">
                    <div class="modal-head">
                        <h2>{{ __('messages.confirm_cancel') }}</h2>
                        <button class="icon-button" data-modal-close>&times;</button>
                    </div>
                    <p>{{ __('messages.cancel_question') }}</p>
                    <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" class="modal-actions">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="small-button" data-modal-close>{{ __('messages.close') }}</button>
                        <button class="danger-button">{{ __('messages.cancel') }}</button>
                    </form>
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr><td colspan="6" class="empty">{{ __('messages.search') }}</td></tr>
@endforelse
