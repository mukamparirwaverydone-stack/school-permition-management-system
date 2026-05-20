<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPMS') — Student Permissions Management</title>
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --success: #15803d;
            --danger: #b91c1c;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            padding: 1.25rem 2rem;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }
        header h1 { font-size: 1.35rem; font-weight: 600; }
        header p { font-size: .85rem; opacity: .9; margin-top: .25rem; }
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
        }
        .auth-card h2 { font-size: 1.2rem; margin-bottom: 1.25rem; color: var(--primary-dark); }
        .form-grid { display: grid; gap: 1rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: .55rem .75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: .95rem;
        }
        .checkbox-row { display: flex; align-items: center; gap: .5rem; font-size: .9rem; }
        .checkbox-row input { width: auto; }
        .btn {
            display: inline-block;
            width: 100%;
            padding: .65rem 1.25rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .btn:hover { background: var(--primary-dark); }
        .alert {
            padding: .75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: .9rem;
        }
        .alert-success { background: #dcfce7; color: var(--success); border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: var(--danger); border: 1px solid #fca5a5; }
        .auth-footer { margin-top: 1.25rem; text-align: center; font-size: .9rem; color: var(--muted); }
        .auth-footer a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }
        .error-msg { color: var(--danger); font-size: .8rem; margin-top: .25rem; }
    </style>
</head>
<body>
    <header>
        <h1>SPMS</h1>
        <p>Student Permissions Management System</p>
    </header>
    <main>
        <div class="auth-card">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
