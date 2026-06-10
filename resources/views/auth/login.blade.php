@extends('layouts.app')

@section('content')
    <section class="auth-panel">
        <h1>{{ __('messages.login') }}</h1>
        <form method="POST" action="{{ route('login') }}" class="form-stack">
            @csrf
            <label>{{ __('messages.email') }}<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>{{ __('messages.password') }}<input type="password" name="password" required></label>
            <label class="checkbox"><input type="checkbox" name="remember"> {{ __('messages.remember') }}</label>
            <button class="primary-button">{{ __('messages.login') }}</button>
        </form>
    </section>
@endsection
