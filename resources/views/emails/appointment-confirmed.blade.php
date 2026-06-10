<h1>{{ __('messages.mail_subject') }}</h1>
<p>{{ __('messages.mail_intro') }}</p>
<ul>
    <li>{{ __('messages.patient') }}: {{ $appointment->patient->name }}</li>
    <li>{{ __('messages.doctor') }}: {{ $appointment->doctor->name }}</li>
    <li>{{ __('messages.service') }}: {{ $appointment->service->name }}</li>
    <li>{{ __('messages.date') }}: {{ $appointment->scheduled_at->format('d/m/Y H:i') }}</li>
</ul>
