@extends('layouts.app')
@section('title', 'Вход')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <h1 class="mb-3">Вход</h1>
        <p>Бронирование помещений для проведения конференций.</p>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <x-input name="login" label="Логин" autocomplete="username" required />
            <x-input name="password" label="Пароль" type="password" autocomplete="current-password" required />
            <button type="submit" class="btn btn-success w-100">Войти</button>
        </form>
        <p class="mt-3">Еще не зарегистрированы? <a href="{{ route('register') }}">Регистрация</a></p>
    </div>
</div>
@endsection
