<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Faculty Workload Management System')</title>
    <style>
        :root {
            --bg-page: #f4f6fb;
            --bg-surface: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-header: #0f172a;
            --bg-header-accent: #1e293b;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-strong: #cbd5e1;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --accent-soft: #eff6ff;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --success-text: #065f46;
            --warning-bg: #fffbeb;
            --warning-border: #fde68a;
            --warning-text: #92400e;
            --info-bg: #f0f9ff;
            --info-border: #bae6fd;
            --info-text: #075985;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #991b1b;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Header */
        .site-header {
            background: linear-gradient(135deg, var(--bg-header) 0%, var(--bg-header-accent) 100%);
            color: #f8fafc;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #ffffff;
            text-decoration: none;
        }

        .brand:hover {
            text-decoration: none;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.04em;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 1.08rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            display: block;
        }

        .brand-subtitle {
            font-size: 0.78rem;
            color: #cbd5e1;
            display: block;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: #e2e8f0;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 0.85rem;
            border-radius: var(--radius-sm);
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            text-decoration: none;
        }

        /* Main */
        .main-content {
            flex: 1;
            padding: 1.75rem 0 2.75rem;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .page-title {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .page-subtitle {
            margin: 0.25rem 0 0;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.58rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            line-height: 1.25;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .btn:hover {
            text-decoration: none;
        }

        .btn:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .btn-primary {
            background-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
        }

        .btn-secondary {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--border-strong);
        }

        .btn-secondary:hover {
            background-color: var(--bg-subtle);
        }

        .btn-danger {
            background-color: var(--danger);
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
        }

        .btn-danger-outline {
            background-color: var(--bg-surface);
            color: var(--danger);
            border-color: var(--danger-border);
        }

        .btn-danger-outline:hover {
            background-color: var(--danger-bg);
            border-color: var(--danger);
        }

        .btn-sm {
            padding: 0.38rem 0.7rem;
            font-size: 0.82rem;
        }

        /* Cards & Alerts */
        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .card-body {
            padding: 1.35rem;
        }

        .alert {
            padding: 0.9rem 1.1rem;
            border-radius: var(--radius-md);
            border: 1px solid;
            margin-bottom: 1.25rem;
            font-size: 0.92rem;
        }

        .alert-success {
            background-color: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .alert-danger {
            background-color: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger-text);
        }

        .alert-title {
            font-weight: 700;
            margin: 0 0 0.35rem;
        }

        .alert ul {
            margin: 0.25rem 0 0 1.2rem;
            padding: 0;
        }

        /* Summary Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .stat-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1rem 1.15rem;
            box-shadow: var(--shadow-sm);
        }

        .stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .stat-value {
            margin-top: 0.3rem;
            font-size: 1.6rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--text-primary);
        }

        /* Forms */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 0.9rem;
            align-items: end;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.15rem;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.38rem;
        }

        .form-field.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.87rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .required-mark {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 0.56rem 0.75rem;
            font-size: 0.93rem;
            font-family: inherit;
            color: var(--text-primary);
            background-color: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: var(--danger);
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }

        .form-hint {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .field-error {
            font-size: 0.82rem;
            color: var(--danger);
            font-weight: 500;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        /* Table */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.91rem;
        }

        .data-table th {
            background-color: var(--bg-subtle);
            color: var(--text-secondary);
            font-size: 0.77rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.82rem 1rem;
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .data-table td {
            padding: 0.92rem 1rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: top;
        }

        .data-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .faculty-name-cell {
            font-weight: 600;
            color: var(--text-primary);
        }

        .mono-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.82rem;
            font-variant-numeric: tabular-nums;
        }

        /* Badges & Pills */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .badge-neutral {
            background-color: #f1f5f9;
            border-color: #e2e8f0;
            color: #334155;
        }

        .badge-info {
            background-color: var(--info-bg);
            border-color: var(--info-border);
            color: var(--info-text);
        }

        .badge-success {
            background-color: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .badge-warning {
            background-color: var(--warning-bg);
            border-color: var(--warning-border);
            color: var(--warning-text);
        }

        .course-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
        }

        .course-pill {
            display: inline-block;
            background-color: var(--accent-soft);
            color: #1e40af;
            border: 1px solid #dbeafe;
            border-radius: 6px;
            padding: 0.16rem 0.5rem;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: nowrap;
        }

        /* Details View */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .detail-item {
            padding: 0.9rem 1rem;
            background-color: var(--bg-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
        }

        .detail-label {
            font-size: 0.77rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.3rem;
        }

        .detail-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Pagination */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
            font-size: 0.86rem;
            color: var(--text-secondary);
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 0.65rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-weight: 500;
            text-decoration: none;
        }

        .page-btn:hover {
            background-color: var(--bg-subtle);
            text-decoration: none;
        }

        .page-btn.active {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .page-btn.disabled {
            color: #94a3b8;
            background-color: var(--bg-subtle);
            pointer-events: none;
        }

        /* Dialog */
        dialog.confirm-dialog {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 0;
            max-width: 440px;
            width: calc(100% - 2rem);
            box-shadow: var(--shadow-md);
            background-color: var(--bg-surface);
            color: var(--text-primary);
        }

        dialog.confirm-dialog::backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
        }

        .dialog-body {
            padding: 1.35rem;
        }

        .dialog-title {
            margin: 0 0 0.45rem;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .dialog-text {
            margin: 0;
            font-size: 0.93rem;
            color: var(--text-secondary);
        }

        .dialog-footer {
            display: flex;
            justify-content: flex-end;
            gap: 0.65rem;
            padding: 0.9rem 1.35rem;
            background-color: var(--bg-subtle);
            border-top: 1px solid var(--border-color);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1.25rem;
            color: var(--text-secondary);
        }

        .empty-state h3 {
            margin: 0 0 0.4rem;
            color: var(--text-primary);
        }

        .site-footer {
            border-top: 1px solid var(--border-color);
            background-color: var(--bg-surface);
            padding: 1rem 0;
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        @media (max-width: 720px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('workloads.index') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">FW</span>
                <span>
                    <span class="brand-title">Faculty Workload Management System</span>
                    <span class="brand-subtitle">Academic Course &amp; Teaching Hours Registry</span>
                </span>
            </a>

            <nav class="nav-actions" aria-label="Primary navigation">
                <a href="{{ route('workloads.index') }}"
                   class="nav-link {{ request()->routeIs('workloads.index', 'home') ? 'active' : '' }}">
                    Workload Directory
                </a>
                <a href="{{ route('workloads.create') }}" class="btn btn-primary btn-sm">
                    + Add Workload
                </a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success" role="status" aria-live="polite">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            Faculty Workload Management System &middot; Record, monitor, and manage semester teaching assignments.
        </div>
    </footer>

    <dialog id="delete-confirm-dialog" class="confirm-dialog" aria-labelledby="delete-dialog-title">
        <div class="dialog-body">
            <h2 id="delete-dialog-title" class="dialog-title">Delete Workload Record?</h2>
            <p id="delete-dialog-message" class="dialog-text">
                Are you sure you want to delete this faculty workload record? This action cannot be undone.
            </p>
        </div>
        <div class="dialog-footer">
            <button type="button" id="delete-dialog-cancel" class="btn btn-secondary btn-sm">Cancel</button>
            <button type="button" id="delete-dialog-confirm" class="btn btn-danger btn-sm">Delete Record</button>
        </div>
    </dialog>

    <script>
        (function () {
            const dialog = document.getElementById('delete-confirm-dialog');
            const messageEl = document.getElementById('delete-dialog-message');
            const cancelBtn = document.getElementById('delete-dialog-cancel');
            const confirmBtn = document.getElementById('delete-dialog-confirm');
            let pendingForm = null;

            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.matches('[data-confirm-delete]')) {
                    return;
                }

                if (form.dataset.confirmed === 'true') {
                    return;
                }

                event.preventDefault();
                const label = form.getAttribute('data-confirm-name') || 'this faculty workload record';

                if (dialog && typeof dialog.showModal === 'function') {
                    pendingForm = form;
                    messageEl.textContent = 'Are you sure you want to delete the workload record for "' + label + '"? This action cannot be undone.';
                    dialog.showModal();
                } else if (window.confirm('Are you sure you want to delete the workload record for "' + label + '"?')) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });

            if (cancelBtn && dialog) {
                cancelBtn.addEventListener('click', function () {
                    pendingForm = null;
                    dialog.close();
                });
            }

            if (confirmBtn && dialog) {
                confirmBtn.addEventListener('click', function () {
                    if (pendingForm) {
                        const targetForm = pendingForm;
                        pendingForm = null;
                        dialog.close();
                        targetForm.dataset.confirmed = 'true';
                        targetForm.submit();
                    }
                });
            }
        })();
    </script>
</body>
</html>
