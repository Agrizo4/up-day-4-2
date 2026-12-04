@extends('layouts.app')
@section('title', 'Регистрация')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-6">
        <h1 class="mb-3">Регистрация</h1>
        <form action="{{ route('register') }}" method="post">
            @csrf
            <x-input name="login" label="Логин" minlength="6" maxlength="255" pattern="[A-Za-z0-9]+" autocomplete="username" required />
            <p class="form-text">Не менее 6 символов, латинские буквы и цифры.</p>
            <x-input name="password" label="Пароль" type="password" minlength="8" maxlength="72" autocomplete="new-password" required />
            <p class="form-text">Не менее 8 символов.</p>
            <x-input name="name" label="ФИО" maxlength="255" autocomplete="name" required />
            <x-input name="phone" label="Контактный номер телефона" type="tel" maxlength="30" autocomplete="tel" placeholder="+7 (900) 000-00-00" required />
            <x-input name="email" label="E-mail" type="email" maxlength="255" autocomplete="email" required />
            <button type="submit" class="btn btn-success w-100">Зарегистрироваться</button>
        </form>
        <p class="mt-3">Уже зарегистрированы? <a href="{{ route('login') }}">Вход</a></p>
    </div>
</div>
@endsection
