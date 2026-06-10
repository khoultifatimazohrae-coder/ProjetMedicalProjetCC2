@extends('layouts.app')

@section('content')
    <section class="toolbar">
        <div>
            <h1>{{ __('messages.appointments') }}</h1>
            <p class="muted"><span id="appointment-count">{{ $appointments->count() }}</span> {{ strtolower(__('messages.appointments')) }}</p>
        </div>
        <button class="primary-button" data-modal-target="create-modal">+ {{ __('messages.quick_add') }}</button>
    </section>

    <section class="table-zone">
        <input id="appointment-search" class="search-input" type="search" placeholder="{{ __('messages.search') }}" data-search-url="{{ route('appointments.index') }}">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('messages.patient') }}</th>
                        <th>{{ __('messages.doctor') }}</th>
                        <th>{{ __('messages.service') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody id="appointments-table">
                    @include('appointments.partials.rows', ['appointments' => $appointments])
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal" id="create-modal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-head">
                <h2>{{ __('messages.new_appointment') }}</h2>
                <button class="icon-button" data-modal-close>&times;</button>
            </div>
            @include('appointments.partials.form', ['appointment' => null, 'action' => route('appointments.store'), 'method' => 'POST'])
        </div>
    </div>
@endsection
