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
        }
        header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }
        header h1 { font-size: 1.35rem; font-weight: 600; }
        header p { font-size: .85rem; opacity: .9; margin-top: .15rem; }
        nav {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: .25rem;
        }
        nav a {
            color: var(--primary);
            text-decoration: none;
            padding: .75rem 1rem;
            font-size: .9rem;
            font-weight: 500;
            border-bottom: 2px solid transparent;
        }
        nav a:hover, nav a.active { border-bottom-color: var(--primary); background: #eff6ff; }
        main { max-width: 1100px; margin: 0 auto; padding: 1.5rem 2rem 3rem; }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .card h2 { font-size: 1.15rem; margin-bottom: 1rem; color: var(--primary-dark); }
        .alert {
            padding: .75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: .9rem;
        }
        .alert-success { background: #dcfce7; color: var(--success); border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: var(--danger); border: 1px solid #fca5a5; }
        .form-grid { display: grid; gap: 1rem; max-width: 520px; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; }
        input, select, textarea {
            width: 100%;
            padding: .55rem .75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: .95rem;
        }
        textarea { min-height: 90px; resize: vertical; }
        .btn {
            display: inline-block;
            padding: .6rem 1.25rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: var(--primary-dark); }
        .btn-secondary { background: #64748b; }
        .btn-secondary:hover { background: #475569; }
        .actions { margin-top: 1.25rem; display: flex; gap: .75rem; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; }
        th, td { padding: .6rem .75rem; text-align: left; border-bottom: 1px solid var(--border); }
        th { background: #f8fafc; font-weight: 600; color: var(--muted); font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; }
        tr:hover td { background: #f8fafc; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.25rem;
            text-align: center;
        }
        .stat-card .num { font-size: 2rem; font-weight: 700; color: var(--primary); }
        .stat-card .lbl { font-size: .85rem; color: var(--muted); margin-top: .25rem; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
        .menu-item {
            display: block;
            padding: 1.25rem;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
        }
        .menu-item:hover { background: #dbeafe; }
        .menu-item small { display: block; font-weight: 400; color: var(--muted); margin-top: .35rem; font-size: .8rem; }
        .error-msg { color: var(--danger); font-size: .8rem; margin-top: .25rem; }
        .badge { display: inline-block; padding: .15rem .5rem; background: #dbeafe; color: var(--primary); border-radius: 4px; font-size: .75rem; }
        .report-section { margin-bottom: 1.5rem; }
        .profile-block { border: 1px solid var(--border); border-radius: 8px; padding: 1.25rem; margin-bottom: 1rem; }
        .profile-block h3 { color: var(--primary-dark); margin-bottom: .5rem; font-size: 1rem; }
        .profile-meta { font-size: .9rem; margin-bottom: .75rem; }
        .nav-right { margin-left: auto; display: flex; align-items: center; gap: 1rem; padding: .75rem 0; }
        .nav-user { font-size: .85rem; color: var(--muted); }
        .btn-logout {
            padding: .4rem .85rem;
            background: transparent;
            color: var(--danger);
            border: 1px solid #fca5a5;
            border-radius: 6px;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-logout:hover { background: #fee2e2; }
    </style>
</head>
<body>
    <header>
        <h1>SPMS — Student Permissions Management System</h1>
        <p>Record students, staff, and permissions digitally · Approve and report efficiently</p>
    </header>
    <nav>
        <a href="{{ route('student') }}" @class(['active' => request()->routeIs('student*')])>Student</a>
        <a href="{{ route('staff_member') }}" @class(['active' => request()->routeIs('staff_member*')])>Staff Member</a>
        <a href="{{ route('permission') }}" @class(['active' => request()->routeIs('permission*')])>Permission</a>
        <a href="{{ route('report') }}" @class(['active' => request()->routeIs('report')])>Report</a>
        <div class="nav-right">
            <span class="nav-user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>
    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
