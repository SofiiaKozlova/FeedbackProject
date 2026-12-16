@extends('layouts.app')

@section('title', 'Реєстрація · Книга відгуків')

@section('content')
<main class="auth-page">
    <section class="card auth-card">
        <div class="auth-title">
            <div class="brand-mark">✦</div>
            <div class="eyebrow">Приєднуйтеся до спільноти</div>
            <h1>Створити акаунт</h1>
            <p>Це займе лише хвилину — і ви зможете залишати відгуки.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Ваше ім'я</label>
                <input id="name" type="text" name="name" placeholder="Як до вас звертатися?" value="{{ old('name') }}" autocomplete="name" required>
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" placeholder="Не менше 8 символів" autocomplete="new-password" required>
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Повторіть пароль</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Введіть пароль ще раз" autocomplete="new-password" required>
            </div>
            <button class="button full" type="submit">Створити акаунт →</button>
        </form>

        <p class="auth-footer">Уже маєте акаунт? <a href="{{ route('login') }}">Увійти</a></p>
        <a class="back-link" href="{{ route('feedback.index') }}">← Повернутися до відгуків</a>
    </section>
</main>
@endsection
