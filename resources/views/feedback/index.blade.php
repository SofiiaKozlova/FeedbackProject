
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Книга відгуків</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px 15px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .feedback {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .date {
            color: #888;
            font-size: 13px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>📖 Книга відгуків</h1>

    <div class="card">
        <h2>Залишити відгук</h2>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <form action="{{ route('feedback.index') }}" method="POST">
            @csrf

            <label>Ваше ім'я:</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Ваш відгук:</label>
            <textarea name="message" rows="5">{{ old('message') }}</textarea>
            @error('message')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Відправити відгук</button>
        </form>
    </div>

    <div class="card">
        <h2>Останні 10 відгуків</h2>

        @forelse ($feedbacks as $feedback)
            <div class="feedback">
                <h3>{{ $feedback->name }}</h3>

                <p>{{ $feedback->message }}</p>

                <small>Email: {{ $feedback->email }}</small>
                <br>

                <small class="date">
                    {{ $feedback->created_at->format('d.m.Y H:i') }}
                </small>
            </div>
        @empty
            <p>Поки що відгуків немає.</p>
        @endforelse
    </div>

</div>
</body>
</html>

