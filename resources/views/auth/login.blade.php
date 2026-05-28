@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>
    <form class="card form" method="post" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="field">
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required>
        </div>
        <label style="display:flex; gap:8px; align-items:center; margin-bottom:14px;">
            <input style="width:auto" type="checkbox" name="remember" value="1"> Запомнить меня
        </label>
        <button class="btn" type="submit">Войти</button>
    </form>
@endsection
