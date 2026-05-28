@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>
    <form class="card form" method="post" action="{{ route('register') }}">
        @csrf
        <div class="field">
            <label for="name">Имя</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="field">
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required>
        </div>
        <div class="field">
            <label for="password_confirmation">Повторите пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <button class="btn" type="submit">Зарегистрироваться</button>
    </form>
@endsection
