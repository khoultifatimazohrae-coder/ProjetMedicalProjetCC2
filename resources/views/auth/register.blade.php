@extends('layouts.app')

@section('content')
    <section class="auth-panel">
        <h1>{{ __('messages.register') }}</h1>
        <form method="POST" action="{{ route('register') }}" class="form-stack">
            @csrf
            <label>{{ __('messages.name') }}<input type="text" name="name" value="{{ old('name') }}" required autofocus></label>
            <label>{{ __('messages.email') }}<input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>{{ __('messages.phone') }}<input type="text" name="phone" value="{{ old('phone') }}"></label>
            <label>{{ __('messages.password') }}<input type="password" name="password" required></label>
            <label>{{ __('messages.confirm_password') }}<input type="password" name="password_confirmation" required></label>
            <button class="primary-button">{{ __('messages.register') }}</button>
        </form>
    </section>
@endsection
