@extends('layouts.app')

@section('title', 'Вхід · Книга відгуків')

@section('content')
<main class="auth-page">
    <section class="card auth-card">
        <div class="auth-title">
            <div class="brand-mark">✦</div>
            <div class="eyebrow">Раді вас бачити</div>
            <h1>Вхід до акаунта</h1>
            <p>Увійдіть, щоб залишати відгуки та спілкуватися.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">Перевірте введені дані та спробуйте ще раз.</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" placeholder="Ваш пароль" autocomplete="current-password" required>
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <button class="button full" type="submit">Увійти в акаунт →</button>
        </form>

        <p class="auth-footer">Ще немає акаунта? <a href="{{ route('register') }}">Зареєструватися</a></p>
        <a class="back-link" href="{{ route('feedback.index') }}">← Повернутися до відгуків</a>
    </section>
</main>
@endsection
