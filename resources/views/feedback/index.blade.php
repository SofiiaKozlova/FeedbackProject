@extends('layouts.app')

@section('title', 'Книга відгуків')

@section('content')
<main class="page">
    <section class="hero">
        <div class="eyebrow">Ваша думка має значення</div>
        <h1>Поділіться враженнями</h1>
        <p>Читайте думки інших та залишайте власні відгуки.</p>
    </section>

    <section class="card">
        <div class="card-heading">
            <div>
                <h2>Залишити відгук</h2>
                <p class="subheading">Розкажіть, що ви думаєте</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @auth
            <p class="form-note">Відгук буде опубліковано від імені <strong>{{ auth()->user()->name }}</strong>.</p>
            <form action="{{ route('feedback.index') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="message">Текст відгуку</label>
                    <textarea id="message" name="message" rows="5" maxlength="2000" placeholder="Напишіть ваш відгук тут...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <button class="button" type="submit">Опублікувати відгук</button>
            </form>
        @else
            <p class="form-note">Щоб написати відгук, увійдіть у свій акаунт або створіть новий.</p>
            <div class="nav">
                <a class="button" href="{{ route('login') }}">Увійти</a>
                <a class="button button-secondary" href="{{ route('register') }}">Створити акаунт</a>
            </div>
        @endauth
    </section>

    <section class="card">
        <div class="card-heading">
            <div>
                <h2>Відгуки користувачів</h2>
                <p class="subheading">Думки та враження нашої спільноти</p>
            </div>
        </div>

        @forelse ($feedbacks as $feedback)
            @php
                $author = $feedback->user?->name ?? $feedback->name ?? 'Користувач';
                $commentNumber = ($feedbacks->firstItem() ?? 1) + $loop->index;
            @endphp

            <article class="feedback-item">
                <div class="feedback-top">
                    <div class="author">
                        <span class="comment-number">{{ $commentNumber }}</span>
                        <span>{{ $author }}</span>
                    </div>
                    <time class="date" datetime="{{ $feedback->created_at->toISOString() }}">
                        {{ $feedback->created_at->format('d.m.Y · H:i') }}
                    </time>
                </div>
                <p class="message">{{ $feedback->message }}</p>
            </article>
        @empty
            <div class="empty">
                <strong>Поки що відгуків немає</strong>
                <div>Будьте першим, хто поділиться своєю думкою.</div>
            </div>
        @endforelse

        @if ($feedbacks->hasPages())
            <nav class="pagination" aria-label="Навігація сторінками">
                @if ($feedbacks->onFirstPage())
                    <span class="page-link disabled" aria-disabled="true">Назад</span>
                @else
                    <a class="page-link" href="{{ $feedbacks->previousPageUrl() }}">Назад</a>
                @endif

                @foreach ($feedbacks->getUrlRange(1, $feedbacks->lastPage()) as $page => $url)
                    @if ($page == $feedbacks->currentPage())
                        <span class="page-link active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($feedbacks->hasMorePages())
                    <a class="page-link" href="{{ $feedbacks->nextPageUrl() }}">Далі</a>
                @else
                    <span class="page-link disabled" aria-disabled="true">Далі</span>
                @endif

                <div class="pagination-info">
                    Сторінка {{ $feedbacks->currentPage() }} з {{ $feedbacks->lastPage() }}
                    · Усього відгуків: {{ $feedbacks->total() }}
                </div>
            </nav>
        @endif
    </section>
</main>
@endsection
