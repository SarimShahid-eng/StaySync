<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StaySync') — Short Term Rental Calendar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:          #0d0f14;
            --bg-card:     #151820;
            --bg-raised:   #1c1f2a;
            --border:      #252935;
            --border-glow: #2e3a52;
            --text:        #e8eaf0;
            --text-muted:  #6b7280;
            --text-dim:    #9ca3af;
            --gold:        #c9a84c;
            --gold-light:  #e2c47a;
            --teal:        #2dd4bf;
            --teal-dark:   #0f766e;
            --danger:      #f87171;
            --warning:     #fbbf24;
            --success:     #34d399;
            --airbnb:      #ff5a5f;
            --vrbo:         #1a5276;
            --booking:     #003580;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { font-size: 15px; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── SIDEBAR LAYOUT ─────────────────────────────── */
        .app-shell {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gold);
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo .dot {
            width: 8px; height: 8px;
            background: var(--teal);
            border-radius: 50%;
            display: inline-block;
        }

        .brand-sub {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-top: 4px;
        }

        .sidebar-nav {
            padding: 20px 12px;
            flex: 1;
        }

        .nav-section-label {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.14em;
            padding: 0 12px 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--bg-raised);
            color: var(--text);
        }

        .nav-item.active {
            background: rgba(45, 212, 191, 0.12);
            color: var(--teal);
        }

        .nav-item svg { flex-shrink: 0; opacity: 0.7; }
        .nav-item.active svg { opacity: 1; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
        }

        /* ── MAIN CONTENT ───────────────────────────────── */
        .main-content {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .top-bar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text);
        }

        .page-title span {
            color: var(--gold);
            font-style: italic;
        }

        .content-area {
            padding: 32px;
            flex: 1;
        }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.875rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: rgba(52,211,153,0.1); border-color: rgba(52,211,153,0.3); color: var(--success); }
        .alert-warning { background: rgba(251,191,36,0.1); border-color: rgba(251,191,36,0.3); color: var(--warning); }
        .alert-danger  { background: rgba(248,113,113,0.1); border-color: rgba(248,113,113,0.3); color: var(--danger); }

        /* ── CARDS ──────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: var(--text);
        }

        .card-body { padding: 24px; }

        /* ── BUTTONS ────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--teal);
            color: #0d1117;
        }
        .btn-primary:hover { background: #5eead4; }

        .btn-gold {
            background: var(--gold);
            color: #0d1117;
        }
        .btn-gold:hover { background: var(--gold-light); }

        .btn-ghost {
            background: transparent;
            color: var(--text-dim);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--bg-raised); color: var(--text); }

        .btn-danger {
            background: transparent;
            color: var(--danger);
            border: 1px solid rgba(248,113,113,0.3);
        }
        .btn-danger:hover { background: rgba(248,113,113,0.1); }

        .btn-sm { padding: 5px 10px; font-size: 0.78rem; }

        /* ── FORMS ──────────────────────────────────────── */
        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="url"],
        input[type="color"],
        select,
        textarea {
            width: 100%;
            background: var(--bg-raised);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            transition: border-color 0.15s;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(45,212,191,0.1);
        }

        input[type="color"] {
            height: 42px;
            padding: 4px 8px;
            cursor: pointer;
        }

        .form-error {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 4px;
        }

        select option { background: var(--bg-card); }

        /* ── PLATFORM BADGE ─────────────────────────────── */
        .platform-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .platform-airbnb  { background: rgba(255,90,95,0.15);  color: #ff5a5f; }
        .platform-vrbo    { background: rgba(26,82,118,0.3);   color: #5dade2; }
        .platform-booking { background: rgba(0,53,128,0.3);    color: #4a90d9; }
        .platform-other   { background: rgba(107,114,128,0.2); color: #9ca3af; }

        /* ── TABLE ──────────────────────────────────────── */
        table { width: 100%; border-collapse: collapse; }

        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 0.88rem;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--bg-raised); }

        /* ── COLOR SWATCH ───────────────────────────────── */
        .color-swatch {
            width: 14px; height: 14px;
            border-radius: 50%;
            display: inline-block;
            border: 2px solid rgba(255,255,255,0.1);
            vertical-align: middle;
        }

        /* ── OVERLAP WARNING ────────────────────────────── */
        .overlap-badge {
            background: rgba(248,113,113,0.2);
            color: var(--danger);
            border: 1px solid rgba(248,113,113,0.3);
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── RESPONSIVE ─────────────────────────────────── */
        @media (max-width: 768px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .content-area { padding: 20px 16px; }
        }

        /* ── SYNC STATUS ────────────────────────────────── */
        .sync-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--success);
            display: inline-block;
            margin-right: 4px;
            box-shadow: 0 0 6px var(--success);
        }

        .sync-dot.stale { background: var(--warning); box-shadow: 0 0 6px var(--warning); }
        .sync-dot.never { background: var(--danger);  box-shadow: 0 0 6px var(--danger); }
    </style>
</head>
<body>
<div class="app-shell">
    <!-- ── SIDEBAR ── -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <span class="dot"></span> StaySync
            </div>
            <div class="brand-sub">Rental Calendar</div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Views</div>

            <a href="{{ route('calendar.index') }}"
               class="nav-item {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/>
                </svg>
                Monthly Calendar
            </a>

            <a href="{{ route('calendar.list') }}"
               class="nav-item {{ request()->routeIs('calendar.list') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
                    <line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/>
                    <line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                </svg>
                Booking List
            </a>

            <div class="nav-section-label" style="margin-top: 20px;">Management</div>

            <a href="{{ route('sources.index') }}"
               class="nav-item {{ request()->routeIs('sources.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
                </svg>
                iCal Sources
            </a>

            <a href="{{ route('sources.create') }}"
               class="nav-item {{ request()->routeIs('sources.create') ? 'active' : '' }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                Add Source
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('sources.sync-all') }}">
                @csrf
                <button type="submit" class="btn btn-ghost" style="width:100%; justify-content:center; margin-bottom:12px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                    Sync All Sources
                </button>
            </form>
            @auth
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0 0;border-top:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:9px;overflow:hidden;">
                    <div style="width:30px;height:30px;border-radius:50%;background:rgba(45,212,191,0.15);border:1px solid var(--teal);display:flex;align-items:center;justify-content:center;font-size:0.78rem;font-weight:700;color:var(--teal);flex-shrink:0;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div style="overflow:hidden;">
                        <div style="font-size:0.8rem;font-weight:500;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                        <div style="font-size:0.7rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="flex-shrink:0;">
                    @csrf
                    <button type="submit" title="Sign out" style="background:none;border:none;cursor:pointer;padding:6px;border-radius:6px;color:var(--text-muted);transition:color 0.15s,background 0.15s;" onmouseover="this.style.color='var(--danger)';this.style.background='rgba(248,113,113,0.1)'" onmouseout="this.style.color='var(--text-muted)';this.style.background='none'">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </aside>

    <!-- ── MAIN ── -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">@yield('page-title', '<span>StaySync</span> Dashboard')</div>
            <div style="display:flex; gap:10px; align-items:center;">
                @yield('top-actions')
            </div>
        </div>

        <div class="content-area">
            @foreach(['success','warning','danger'] as $type)
                @if(session($type))
                    <div class="alert alert-{{ $type }}">
                        @if($type === 'success') ✓ @elseif($type === 'warning') ⚠ @else ✕ @endif
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            @yield('content')
        </div>
    </div>
</div>

@yield('scripts')
</body>
</html>
