<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskFlow') — Modern Todo App</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:        #6366f1;
            --primary-dark:   #4f46e5;
            --primary-light:  #eef2ff;
            --accent:         #f59e0b;
            --success:        #10b981;
            --danger:         #ef4444;
            --warning:        #f59e0b;
            --info:           #3b82f6;
            --surface:        #ffffff;
            --surface-2:      #f8fafc;
            --border:         #e2e8f0;
            --text:           #0f172a;
            --text-muted:     #64748b;
            --sidebar-w:      260px;
            --radius:         14px;
            --shadow-sm:      0 1px 3px rgba(0,0,0,.08);
            --shadow:         0 4px 16px rgba(0,0,0,.10);
            --shadow-lg:      0 12px 40px rgba(99,102,241,.15);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface-2);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px; font-weight: 800;
            box-shadow: 0 4px 12px rgba(99,102,241,.35);
        }

        .brand-name {
            font-size: 1.1rem; font-weight: 800;
            color: var(--text); letter-spacing: -.5px;
        }

        .brand-tagline { font-size: .7rem; color: var(--text-muted); }

        .sidebar-nav { padding: 16px 12px; flex: 1; }

        .nav-label {
            font-size: .65rem; font-weight: 700;
            color: var(--text-muted); letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0 8px; margin: 16px 0 6px;
        }

        .nav-link-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            color: var(--text-muted); font-size: .88rem; font-weight: 500;
            text-decoration: none; transition: all .2s;
            margin-bottom: 2px;
        }

        .nav-link-item:hover,
        .nav-link-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-link-item i { font-size: 1rem; }

        .nav-badge {
            margin-left: auto;
            background: var(--primary-light);
            color: var(--primary);
            font-size: .68rem; font-weight: 700;
            padding: 2px 8px; border-radius: 20px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            font-size: .78rem; color: var(--text-muted);
        }

        /* ── Main content ── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 32px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }

        .page-title { font-size: 1.25rem; font-weight: 800; letter-spacing: -.4px; }
        .page-subtitle { font-size: .8rem; color: var(--text-muted); }

        /* ── Page body ── */
        .page-body { padding: 28px 32px; }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            box-shadow: var(--shadow-sm);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }

        .stat-value { font-size: 2rem; font-weight: 800; letter-spacing: -1px; }
        .stat-label { font-size: .78rem; color: var(--text-muted); font-weight: 500; }

        /* ── Card ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .card-header-custom {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }

        /* ── Table ── */
        .table { margin-bottom: 0; }

        .table thead th {
            background: var(--surface-2);
            font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            padding: 12px 16px;
        }

        .table tbody tr {
            transition: background .15s;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover { background: #fafbff; }
        .table tbody tr:last-child { border-bottom: none; }
        .table td { padding: 14px 16px; vertical-align: middle; }

        /* ── Todo title ── */
        .todo-title {
            font-weight: 600; font-size: .92rem;
            color: var(--text);
        }

        .todo-title.completed {
            text-decoration: line-through;
            color: var(--text-muted);
        }

        .todo-desc {
            font-size: .78rem; color: var(--text-muted);
            margin-top: 2px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ── Badges ── */
        .badge {
            font-size: .68rem; font-weight: 700;
            padding: 4px 10px; border-radius: 20px;
            letter-spacing: .3px;
        }

        .badge-priority-high   { background: #fee2e2; color: #dc2626; }
        .badge-priority-medium { background: #fef3c7; color: #d97706; }
        .badge-priority-low    { background: #d1fae5; color: #059669; }

        .badge-status-done     { background: #d1fae5; color: #059669; }
        .badge-status-progress { background: #dbeafe; color: #2563eb; }
        .badge-status-pending  { background: #f1f5f9; color: #64748b; }

        .badge-overdue { background: #fee2e2; color: #dc2626; }

        /* ── Action Buttons ── */
        .btn-action {
            width: 30px; height: 30px; border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-muted);
            font-size: .82rem;
            transition: all .15s;
            text-decoration: none;
        }

        .btn-action:hover { background: var(--primary-light); color: var(--primary); border-color: var(--primary); }
        .btn-action.danger:hover { background: #fee2e2; color: var(--danger); border-color: var(--danger); }
        .btn-action.success:hover { background: #d1fae5; color: var(--success); border-color: var(--success); }

        /* ── Buttons ── */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff; border: none;
            padding: 10px 20px; border-radius: 10px;
            font-weight: 600; font-size: .88rem;
            box-shadow: 0 4px 12px rgba(99,102,241,.3);
            transition: all .2s; cursor: pointer;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: 6px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,.4);
            color: #fff;
        }

        /* ── Filter bar ── */
        .filter-bar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 20px;
            box-shadow: var(--shadow-sm);
        }

        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: .85rem;
            padding: 9px 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .form-label { font-size: .8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 5px; }

        /* ── Alert ── */
        .alert-custom {
            border: none; border-radius: 12px;
            padding: 14px 18px; font-size: .88rem; font-weight: 500;
            display: flex; align-items: center; gap: 10px;
        }

        .alert-success-custom { background: #d1fae5; color: #065f46; }
        .alert-danger-custom  { background: #fee2e2; color: #7f1d1d; }

        /* ── Due date chip ── */
        .due-chip {
            font-size: .72rem; font-weight: 600;
            font-family: 'DM Mono', monospace;
            color: var(--text-muted);
        }

        .due-chip.overdue { color: var(--danger); }

        /* ── Empty state ── */
        .empty-state {
            text-align: center; padding: 60px 20px;
        }

        .empty-icon {
            font-size: 3.5rem; margin-bottom: 16px;
            opacity: .4;
        }

        /* ── Pagination ── */
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            font-size: .82rem;
            color: var(--text-muted);
            border-color: var(--border);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .page-body { padding: 16px; }
            .topbar { padding: 14px 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-logo">T</div>
                <div>
                    <div class="brand-name">TaskFlow</div>
                    <div class="brand-tagline">Stay productive ✦</div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Menu</div>
            <a href="{{ route('todos.index') }}"
               class="nav-link-item {{ request()->routeIs('todos.index') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                All Tasks
            </a>
            <a href="{{ route('todos.index', ['status' => 'pending']) }}"
               class="nav-link-item {{ request('status') === 'pending' ? 'active' : '' }}">
                <i class="bi bi-circle"></i>
                Pending
            </a>
            <a href="{{ route('todos.index', ['status' => 'in_progress']) }}"
               class="nav-link-item {{ request('status') === 'in_progress' ? 'active' : '' }}">
                <i class="bi bi-arrow-clockwise"></i>
                In Progress
            </a>
            <a href="{{ route('todos.index', ['status' => 'completed']) }}"
               class="nav-link-item {{ request('status') === 'completed' ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                Completed
            </a>

            <div class="nav-label">Priority</div>
            <a href="{{ route('todos.index', ['priority' => 'high']) }}"
               class="nav-link-item {{ request('priority') === 'high' ? 'active' : '' }}">
                <i class="bi bi-fire" style="color:#ef4444;"></i>
                High Priority
            </a>
            <a href="{{ route('todos.index', ['priority' => 'medium']) }}"
               class="nav-link-item {{ request('priority') === 'medium' ? 'active' : '' }}">
                <i class="bi bi-dash-circle" style="color:#f59e0b;"></i>
                Medium Priority
            </a>
            <a href="{{ route('todos.index', ['priority' => 'low']) }}"
               class="nav-link-item {{ request('priority') === 'low' ? 'active' : '' }}">
                <i class="bi bi-arrow-down-circle" style="color:#10b981;"></i>
                Low Priority
            </a>

            <div class="nav-label">Actions</div>
            <a href="{{ route('todos.create') }}"
               class="nav-link-item {{ request()->routeIs('todos.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                New Task
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#a855f7);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;font-weight:700;">U</div>
                <div>
                    <div style="font-size:.78rem;font-weight:600;color:var(--text);">User</div>
                    <div style="font-size:.68rem;">Laravel App</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ── MAIN CONTENT ── -->
    <main class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-subtitle">@yield('page-subtitle', 'Manage your tasks efficiently')</div>
            </div>
            <a href="{{ route('todos.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> New Task
            </a>
        </div>

        <!-- Alerts -->
        <div class="px-4 pt-3">
            @if(session('success'))
                <div class="alert-custom alert-success-custom mb-0">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-custom alert-danger-custom mb-0">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Page body -->
        <div class="page-body">
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
