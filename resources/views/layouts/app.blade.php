
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library System')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink-light: #FFF7FA;
            --pink-soft: #FCE8EF;
            --pink-sidebar: #F6DCE6;
            --pink-main: #D77D9A;
            --pink-dark: #AD536F;
            --pink-hover: #EAC0CF;
            --text-dark: #49343D;
            --text-muted: #927C85;
            --white: #FFFFFF;
            --border: #F1E2E8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--pink-light);
            color: var(--text-dark);
            font-family: 'DM Sans', sans-serif;
        }

        /* Main Layout */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background: var(--pink-sidebar);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: var(--pink-dark);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--pink-dark);
            margin: 0;
        }

        .brand-subtitle {
            font-size: 11px;
            color: var(--text-muted);
            margin: 2px 0 0;
        }

        .nav-label {
            color: #A17C8A;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border-radius: 11px;
            color: #765361;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .sidebar-nav a:hover {
            background: var(--pink-hover);
            color: var(--pink-dark);
            transform: translateX(3px);
        }

        .sidebar-nav a.active {
            background: var(--pink-dark);
            color: white;
            box-shadow: 0 5px 12px rgba(173, 83, 111, 0.18);
        }

        .nav-icon {
            font-size: 18px;
            width: 23px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 12px 0;
        }

        .sidebar-note {
            background: rgba(255, 255, 255, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            padding: 15px;
        }

        .sidebar-note p {
            font-size: 12px;
            color: #896675;
            margin: 0;
            line-height: 1.6;
        }

        /* Main Area */
        .main-area {
            flex: 1;
            min-width: 0;
            padding: 35px 45px;
        }

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .page-title {
            color: var(--text-dark);
            font-size: 27px;
            font-weight: 800;
            margin: 0;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin: 6px 0 0;
        }

        .header-tag {
            background: var(--pink-soft);
            color: var(--pink-dark);
            border: 1px solid var(--border);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Content Cards */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(120, 70, 90, 0.04);
        }

        .card-body {
            padding: 28px;
        }

        /* Buttons */
        .btn {
            border-radius: 9px;
            padding: 10px 17px;
            font-weight: 600;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--pink-dark);
            border-color: var(--pink-dark);
            color: white;
        }

        .btn-primary:hover {
            background: #93415B;
            border-color: #93415B;
            color: white;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--pink-soft);
            border-color: var(--border);
            color: var(--pink-dark);
        }

        .btn-secondary:hover {
            background: var(--pink-hover);
            color: var(--pink-dark);
        }

        /* Tables */
        .table {
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background: #FCECF2;
            color: #875367;
            font-size: 13px;
            font-weight: 700;
            padding: 15px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            color: #66515A;
            font-size: 13px;
            padding: 15px;
            border-color: #F5EAF0;
        }

        .table tbody tr:hover {
            background: #FFFAFC;
        }

        /* Forms */
        .form-label {
            color: #684B57;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #EAD6DF;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
            color: var(--text-dark);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--pink-main);
            box-shadow: 0 0 0 3px rgba(215, 125, 154, 0.13);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-success {
            background: #EDF7EF;
            color: #426B4A;
        }

        .alert-danger {
            background: #FFF0F2;
            color: #9B4057;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
                min-height: auto;
                padding: 20px;
            }

            .brand {
                padding-bottom: 20px;
            }

            .sidebar-bottom {
                display: none;
            }

            .sidebar-nav {
                gap: 5px;
            }

            .main-area {
                padding: 25px 18px;
            }

            .top-header {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .page-title {
                font-size: 23px;
            }

            .card-body {
                padding: 18px;
            }
        }
        /* Success Popup */
        .pink-popup {
            border-radius: 20px !important;
            padding: 30px !important;
            box-shadow: 0 15px 45px rgba(120, 70, 90, 0.15) !important;
            font-family: 'DM Sans', sans-serif !important;
        }

        .pink-popup-title {
            color: #49343D !important;
            font-weight: 800 !important;
        }

        .pink-confirm-btn {
            border-radius: 9px !important;
            padding: 11px 25px !important;
            font-weight: 700 !important;
        }
    </style>
</head>

<body>

<div class="app-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">📚</div>

            <div>
                <h4 class="brand-name">Library System</h4>
                <p class="brand-subtitle">Book Borrowing Log</p>
            </div>
        </div>

        <p class="nav-label">MAIN MENU</p>

        <nav class="sidebar-nav">

            <a href="{{ route('books.index') }}"
               class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                <span class="nav-icon">📖</span>
                <span>Book Management</span>
            </a>

            <a href="{{ route('borrowings.index') }}"
               class="{{ request()->routeIs('borrowings.index') ? 'active' : '' }}">
                <span class="nav-icon">📋</span>
                <span>Borrowing Records</span>
            </a>

            <a href="{{ route('borrowings.create') }}"
               class="{{ request()->routeIs('borrowings.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span>
                <span>Borrow a Book</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-note">
                <p>
                    🌸 Keep your library organized.
                    Manage books and borrowing records in one place.
                </p>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-area">

        <header class="top-header">

            <div>
                <h2 class="page-title">@yield('heading', 'Dashboard')</h2>

                <p class="page-subtitle">
                    Welcome to your Library Book Borrowing Log
                </p>
            </div>

            <div class="header-tag">
                🌸 Library Management
            </div>

        </header>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: @json(session('success')),
                        confirmButtonText: 'Continue',
                        confirmButtonColor: '#AD536F',
                        background: '#FFF7FA',
                        color: '#49343D',
                        customClass: {
                            popup: 'pink-popup',
                            title: 'pink-popup-title',
                            confirmButton: 'pink-confirm-btn'
                        }
                    });
                });
            </script>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Book Cannot Be Deleted',
                        text: @json(session('error')),
                        confirmButtonText: 'Got it',
                        confirmButtonColor: '#AD536F',
                        background: '#FFF7FA',
                        color: '#49343D',
                        width: '420px',
                        customClass: {
                            popup: 'pink-popup',
                            title: 'pink-popup-title',
                            confirmButton: 'pink-confirm-btn'
                        }
                    });
                });
            </script>
        @endif

        <!-- PAGE CONTENT -->
        @yield('content')

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
