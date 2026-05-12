<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Domain CRM')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f8fb;
            --panel: #ffffff;
            --text: #172033;
            --muted: #697386;
            --line: #d9e1ec;
            --primary: #175cd3;
            --primary-dark: #0b3b8f;
            --success: #067647;
            --danger: #b42318;
            --warning: #b54708;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 15px;
            letter-spacing: 0;
        }

        a { color: inherit; text-decoration: none; }

        .shell { min-height: 100vh; }

        .topbar {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner,
        .container {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .topbar-inner {
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand { font-weight: 750; font-size: 18px; }

        .nav {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
        }

        .container { padding: 28px 0 48px; }

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        h1 { margin: 0 0 6px; font-size: 28px; line-height: 1.2; }
        h2 { margin: 0 0 16px; font-size: 20px; }
        p { margin: 0; color: var(--muted); }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 20px;
        }

        .stack { display: grid; gap: 16px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .field { display: grid; gap: 7px; }
        .field.full { grid-column: 1 / -1; }

        label { font-weight: 650; color: #27364f; }

        input,
        select {
            width: 100%;
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 9px 11px;
            background: #fff;
            color: var(--text);
        }

        input[type="checkbox"] { width: 17px; min-height: 17px; }

        .check-row {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            color: #27364f;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 8px 13px;
            background: #fff;
            color: #27364f;
            cursor: pointer;
            font-weight: 650;
        }

        .btn.primary { border-color: var(--primary); background: var(--primary); color: #fff; }
        .btn.primary:hover { background: var(--primary-dark); }
        .btn.danger { border-color: #fecdca; color: var(--danger); }
        .btn.link { border-color: transparent; background: transparent; padding-inline: 4px; }

        .alert {
            margin-bottom: 16px;
            border-radius: 8px;
            padding: 12px 14px;
            border: 1px solid #b7e4cf;
            background: #ecfdf3;
            color: #05603a;
        }

        .alert.error {
            border-color: #fecdca;
            background: #fffbfa;
            color: var(--danger);
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 13px 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 12px; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .status.up { background: #ecfdf3; color: var(--success); }
        .status.down { background: #fffbfa; color: var(--danger); }
        .status.unknown { background: #fff8e6; color: var(--warning); }
        .muted { color: var(--muted); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        .empty { padding: 34px 20px; text-align: center; color: var(--muted); }
        .pagination { margin-top: 16px; }

        @media (max-width: 760px) {
            .topbar-inner,
            .page-head { align-items: stretch; flex-direction: column; }
            .grid { grid-template-columns: 1fr; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="{{ route('domains.index') }}">Domain CRM</a>
                <nav class="nav">
                    @auth
                        <span>{{ auth()->user()->email }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn link" type="submit">Выйти</button>
                        </form>
                    @else
                        <a class="btn link" href="{{ route('login') }}">Вход</a>
                        <a class="btn primary" href="{{ route('register') }}">Регистрация</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="container">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert error">
                    <strong>Проверьте форму.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
