<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>@yield('title', 'Книга відгуків')</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --surface: #fff;
            --text: #172033;
            --muted: #748096;
            --line: #e8edf4;
            --primary: #2864dc;
            --primary-dark: #1d4fb8;
            --accent: #16a6a0;
            --danger: #c83d52;
            --shadow: 0 16px 45px rgba(27, 44, 78, .07);
            --radius: 20px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background: radial-gradient(circle at 12% 0%, rgba(40,100,220,.08), transparent 28rem), var(--bg);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            line-height: 1.6;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); }
        .topbar { background: rgba(255,255,255,.9); border-bottom: 1px solid #e2e8f2; }
        .topbar-inner {
            max-width: 1080px; margin: 0 auto; padding: 17px 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 18px;
        }
        .brand { display:flex; align-items:center; gap:12px; color:var(--text); font-weight:800; font-size:18px; letter-spacing:-.3px; }
        .brand-mark {
            width: 12px; height: 12px; border-radius: 4px;
            background: linear-gradient(135deg,var(--primary),#4e8cf0);
            box-shadow: 0 4px 12px rgba(40,100,220,.22);
        }
        .nav { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .nav form { margin: 0; }
        .nav-user { color:var(--muted); font-size:14px; margin-right:5px; }
        .page { width:min(820px, calc(100% - 32px)); margin:46px auto 70px; }
        .hero { text-align:center; margin:0 auto 28px; max-width:650px; }
        .eyebrow { color:var(--accent); text-transform:uppercase; font-weight:800; letter-spacing:1.7px; font-size:11px; }
        h1 { margin:8px 0; font-size:clamp(29px, 5vw, 42px); line-height:1.15; letter-spacing:-1.3px; }
        .hero p { color:var(--muted); margin:0; font-size:16px; }
        .card {
            background:var(--surface); border:1px solid rgba(230,235,244,.9);
            border-radius:var(--radius); padding:28px; margin:18px 0; box-shadow:var(--shadow);
        }
        .card-heading { display:flex; align-items:center; margin:0 0 20px; }
        h2 { font-size:20px; line-height:1.3; margin:0; letter-spacing:-.35px; }
        .subheading { color:var(--muted); font-size:13px; margin:3px 0 0; }
        .button {
            display:inline-flex; align-items:center; justify-content:center; gap:8px;
            min-height:40px; padding:9px 16px; border:1px solid transparent; border-radius:10px;
            background:var(--primary); color:white; font:inherit; font-size:14px; font-weight:700;
            cursor:pointer; transition:.18s ease;
        }
        .button:hover { background:var(--primary-dark); color:#fff; transform:translateY(-1px); }
        .button-secondary { background:#fff; color:#34415a; border-color:var(--line); }
        .button-secondary:hover { background:#f7f9fc; color:var(--text); border-color:#d5deeb; }
        .button-quiet { background:transparent; color:var(--muted); border-color:var(--line); }
        .button-quiet:hover { background:#f7f9fc; color:var(--text); }
        .button-small { min-height:35px; padding:6px 12px; font-size:13px; }
        .field { margin:0 0 17px; }
        label { display:block; font-size:13px; font-weight:700; color:#39465d; margin-bottom:7px; }
        input, textarea {
            width:100%; border:1px solid #dfe5ef; border-radius:12px; padding:13px 14px;
            background:#fbfcfe; color:var(--text); font:inherit; font-size:15px; outline:none;
            transition:border-color .15s, box-shadow .15s, background .15s;
        }
        input:focus, textarea:focus { border-color:#80a8f3; background:#fff; box-shadow:0 0 0 4px rgba(40,100,220,.10); }
        textarea { resize:vertical; min-height:132px; }
        .form-note { color:var(--muted); font-size:13px; margin:0 0 17px; }
        .alert { padding:13px 15px; border-radius:12px; margin:0 0 16px; font-size:14px; }
        .alert-success { background:#eaf8f3; color:#16734f; border:1px solid #cceede; }
        .alert-error { background:#fff0f1; color:var(--danger); border:1px solid #f6d5da; }
        .error-text { color:var(--danger); font-size:13px; margin:6px 0 0; }
        .feedback-item { padding:20px 0; border-bottom:1px solid var(--line); }
        .feedback-item:first-of-type { padding-top:2px; }
        .feedback-item:last-child { border-bottom:0; padding-bottom:0; }
        .feedback-top { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:9px; }
        .author { display:flex; align-items:center; gap:10px; font-weight:750; font-size:15px; }
        .comment-number {
            width:34px; height:34px; border-radius:50%; display:grid; place-items:center;
            color:#2457b6; background:#eaf1ff; font-size:13px; font-weight:800; flex:none;
            font-variant-numeric: tabular-nums;
        }
        .date { color:#98a2b3; font-size:12px; white-space:nowrap; }
        .message { margin:0; color:#48546a; font-size:14px; line-height:1.75; overflow-wrap:anywhere; }
        .empty { text-align:center; padding:34px 12px; color:var(--muted); }
        .pagination {
            display:flex; justify-content:center; align-items:center; flex-wrap:wrap;
            gap:7px; margin-top:25px; padding-top:20px; border-top:1px solid var(--line);
        }
        .page-link {
            min-width:36px; height:36px; padding:0 10px; display:inline-flex; align-items:center; justify-content:center;
            border:1px solid var(--line); border-radius:10px; background:#fff; color:#536078;
            font-size:13px; font-weight:700;
        }
        .page-link:hover { background:#f0f5ff; border-color:#cbdafa; color:var(--primary); }
        .page-link.active { background:var(--primary); color:#fff; border-color:var(--primary); }
        .page-link.disabled { opacity:.38; pointer-events:none; }
        .pagination-info { width:100%; text-align:center; color:var(--muted); font-size:12px; margin-top:7px; }
        .auth-page { width:min(460px, calc(100% - 32px)); margin:58px auto 70px; }
        .auth-card { padding:34px; }
        .auth-title { text-align:center; margin-bottom:25px; }
        .auth-title h1 { font-size:29px; }
        .auth-title p { color:var(--muted); margin:7px 0 0; font-size:14px; }
        .full { width:100%; }
        .auth-footer { text-align:center; color:var(--muted); font-size:14px; margin:20px 0 0; }
        .back-link { display:block; text-align:center; margin-top:18px; font-size:13px; }
        .footer { text-align:center; color:#a0a9b8; font-size:12px; padding:0 15px 28px; }
        @media (max-width:600px) {
            .topbar-inner { padding:13px 16px; }
            .brand { font-size:16px; }
            .nav { gap:7px; }
            .nav-user { display:none; }
            .page { margin:32px auto 48px; }
            .card { padding:21px 18px; border-radius:17px; }
            .auth-page { margin:32px auto 48px; }
            .auth-card { padding:25px 20px; }
            .feedback-top { align-items:flex-start; flex-direction:column; gap:5px; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('feedback.index') }}">
            <span class="brand-mark" aria-hidden="true"></span>
            <span>Книга відгуків</span>
        </a>
        <nav class="nav">
            @auth
                <span class="nav-user">Вітаємо, <strong>{{ auth()->user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="button button-secondary button-small" type="submit">Вийти</button>
                </form>
            @else
                <a class="button button-quiet button-small" href="{{ route('login') }}">Увійти</a>
                <a class="button button-small" href="{{ route('register') }}">Реєстрація</a>
            @endauth
        </nav>
    </div>
</header>

@yield('content')

<footer class="footer">Книга відгуків · Дякуємо, що ділитеся своєю думкою</footer>
</body>
</html>
