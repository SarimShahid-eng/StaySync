<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StaySync — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0d0f14;
            --bg-card:   #151820;
            --bg-raised: #1c1f2a;
            --border:    #252935;
            --text:      #e8eaf0;
            --text-muted:#6b7280;
            --text-dim:  #9ca3af;
            --gold:      #c9a84c;
            --teal:      #2dd4bf;
            --danger:    #f87171;
            --warning:   #fbbf24;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -30%; left: -20%;
            width: 60%; height: 60%;
            background: radial-gradient(ellipse, rgba(45,212,191,0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -30%; right: -20%;
            width: 60%; height: 60%;
            background: radial-gradient(ellipse, rgba(201,168,76,0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .bg-grid {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .wrap {
            position: relative; z-index: 1;
            width: 100%; max-width: 420px;
            padding: 20px;
            animation: fadeUp 0.45s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .dot {
            width: 10px; height: 10px;
            background: var(--teal);
            border-radius: 50%;
            box-shadow: 0 0 12px var(--teal);
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%,100% { box-shadow: 0 0 8px var(--teal); }
            50%      { box-shadow: 0 0 22px var(--teal); }
        }

        .brand-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.18em;
            margin-top: 6px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 80px rgba(45,212,191,0.03);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            margin-bottom: 4px;
        }

        .card-title span { color: var(--gold); font-style: italic; }

        .card-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-danger  { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.3); color: var(--danger); }
        .alert-warning { background: rgba(251,191,36,0.1);  border: 1px solid rgba(251,191,36,0.3);  color: var(--warning); }
        .alert-success { background: rgba(52,211,153,0.1);  border: 1px solid rgba(52,211,153,0.3);  color: #34d399; }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 0.73rem;
            font-weight: 600;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 0.09em;
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-wrap svg {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--bg-raised);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 14px 11px 40px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.92rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(45,212,191,0.1);
        }

        input.is-error { border-color: var(--danger); }

        .field-error {
            color: var(--danger);
            font-size: 0.73rem;
            margin-top: 5px;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            color: var(--text-dim);
            cursor: pointer;
        }

        input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--teal);
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--teal), #0d9488);
            color: #0d1117;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            letter-spacing: 0.02em;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(45,212,191,0.3);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .footer strong { color: var(--gold); }
    </style>
</head>
<body>
<div class="bg-grid"></div>

<div class="wrap">
    <div class="brand">
        <div class="brand-logo"><span class="dot"></span> StaySync</div>
        <div class="brand-sub">Short Term Rental Calendar</div>
    </div>

    <div class="card">
        <div class="card-title">Welcome <span>back</span></div>
        <div class="card-sub">Sign in to manage your rental calendars</div>

        @if(session('status'))
            <div class="alert alert-success">✓ {{ session('status') }}</div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">⚠ {{ session('warning') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">✕ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="you@example.com"
                           autocomplete="email" autofocus
                           class="{{ $errors->has('email') ? 'is-error' : '' }}"
                           required>
                </div>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••"
                           autocomplete="current-password"
                           class="{{ $errors->has('password') ? 'is-error' : '' }}"
                           required>
                </div>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <label class="check-label" for="remember">
                    <input type="checkbox" id="remember" name="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    Keep me signed in
                </label>
            </div>

            <button type="submit" class="btn-submit">Sign In →</button>
        </form>
    </div>

    <div class="footer">StaySync &mdash; <strong>Rental Calendar Dashboard</strong></div>
</div>
</body>
</html>
