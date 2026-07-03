<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Сокращатель ссылок | Food Ninja</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --bg-gradient-start: #0f172a;
            --bg-gradient-end: #1e1b4b;
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: rgba(255, 255, 255, 0.1);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --primary-accent: #6366f1;
            --primary-hover: #4f46e5;
            --success-color: #10b981;
            --error-bg: rgba(239, 68, 68, 0.2);
            --error-border: rgba(239, 68, 68, 0.4);
            --error-text: #fca5a5;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(135deg, var(--bg-gradient-start), var(--bg-gradient-end));
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            box-sizing: border-box;
        }

        header {
            width: 100%;
            max-width: 800px;
            padding: 2rem 1rem 1rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-icon {
            width: 1.75rem;
            height: 1.75rem;
            color: #818cf8;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            border: 1px solid var(--card-border);
            background: rgba(255, 255, 255, 0.05);
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .nav-link.accent {
            background: var(--primary-accent);
            border-color: var(--primary-accent);
        }

        .nav-link.accent:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        main {
            width: 100%;
            max-width: 800px;
            padding: 1rem;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        h1 {
            font-size: 2.25rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
            text-align: center;
            letter-spacing: -0.025em;
        }

        .subtitle {
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 2.5rem;
            font-size: 1.05rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        input {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--card-border);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        button.btn-submit {
            background: var(--primary-accent);
            color: white;
            border: none;
            padding: 0.85rem;
            font-size: 1.05rem;
            font-weight: 700;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        button.btn-submit:hover {
            background: var(--primary-hover);
        }

        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 1.25rem;
        }

        .result-box {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-title {
            color: var(--success-color);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .result-link-container {
            display: flex;
            width: 100%;
            gap: 0.5rem;
        }

        .result-link-container input {
            flex: 1;
            background: rgba(0, 0, 0, 0.2);
            text-align: center;
            font-weight: 700;
            color: var(--success-color);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .btn-copy {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 0 1.25rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-copy:hover {
            opacity: 0.9;
        }

        .history-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 0.5rem;
        }

        .history-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
        }

        .history-subtitle {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .history-item {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--card-border);
            border-radius: 0.5rem;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .history-item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-short-url {
            color: #818cf8;
            font-weight: 700;
            text-decoration: none;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .history-short-url:hover {
            text-decoration: underline;
            color: #a5b4fc;
        }

        .history-date {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .history-long-url {
            font-size: 0.85rem;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .promo-box {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 1rem;
        }

        .promo-box a {
            color: #818cf8;
            text-decoration: none;
            font-weight: 700;
        }

        .promo-box a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">
            <svg class="logo-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"></path>
            </svg>
            <span>Food Ninja Links</span>
        </a>
        <div class="nav-links">
            @auth
                <a href="/admin" class="nav-link accent">Личный кабинет</a>
            @else
                <a href="/admin/login" class="nav-link">Войти</a>
                <a href="/admin/register" class="nav-link accent">Регистрация</a>
            @endauth
        </div>
    </header>

    <main>
        <section class="card">
            <h1>Сократите вашу ссылку</h1>
            <p class="subtitle">Сделайте ваши длинные ссылки короткими, удобными и отслеживайте переходы по ним.</p>

            @if (session('success_code'))
                <div class="result-box">
                    <div class="result-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Ссылка успешно сокращена!
                    </div>
                    <div class="result-link-container">
                        <input type="text" id="shortenedUrl" value="{{ url(session('success_code')) }}" readonly>
                        <button class="btn-copy" onclick="copyToClipboard()">Копировать</button>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('short-link.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="original_url">Длинный URL</label>
                    <input type="url" name="original_url" id="original_url" placeholder="https://example.com/very/long/path/to/page" required value="{{ old('original_url') }}">
                </div>

                <div class="form-group">
                    <label for="custom_code">Собственный код (Необязательно)</label>
                    <input type="text" name="custom_code" id="custom_code" placeholder="my-alias" value="{{ old('custom_code') }}">
                </div>

                <button type="submit" class="btn-submit">
                    Сократить ссылку
                </button>
            </form>

            @guest
                <div class="promo-box">
                    Хотите отслеживать подробную статистику переходов? 
                    <a href="/admin/register">Зарегистрируйтесь</a> в личном кабинете.
                </div>
            @endguest
        </section>

        @if (!empty($recentLinks))
            <section class="history-card">
                <div class="history-header">
                    <h2 class="history-title">История сокращений</h2>
                    <span class="history-subtitle">Последние 10 ссылок в этой сессии</span>
                </div>
                
                <div class="history-list">
                    @foreach ($recentLinks as $link)
                        <div class="history-item">
                            <div class="history-item-top">
                                <a href="{{ $link['short_url'] }}" target="_blank" class="history-short-url">
                                    {{ str_replace(['http://', 'https://'], '', $link['short_url']) }}
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                                <span class="history-date">{{ \Carbon\Carbon::parse($link['created_at'])->diffForHumans() }}</span>
                            </div>
                            <div class="history-long-url" title="{{ $link['original_url'] }}">
                                {{ $link['original_url'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        function copyToClipboard() {
            var copyText = document.getElementById("shortenedUrl");
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices
            navigator.clipboard.writeText(copyText.value).then(function() {
                var copyBtn = document.querySelector(".btn-copy");
                copyBtn.textContent = "Скопировано!";
                copyBtn.style.background = "#059669";
                setTimeout(function() {
                    copyBtn.textContent = "Копировать";
                    copyBtn.style.background = "var(--success-color)";
                }, 2000);
            });
        }
    </script>
</body>
</html>
