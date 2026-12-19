<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema">
    <meta name="author" content="SakCode">
    <title>Sistema - @yield('title', 'Inicio')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">

    @stack('css-datatable')
    @stack('css')
    <style>
        .table-row-interactive {
            cursor: pointer;
            transition: background-color .18s ease, box-shadow .18s ease;
        }

        .table-row-interactive:hover td {
            background-color: rgba(13, 110, 253, .045);
        }

        .table-row-interactive:focus-within td {
            background-color: rgba(13, 110, 253, .08);
        }

        .detail-modal-content {
            color: #1f2937;
        }

        .detail-modal-content .detail-hero {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #e9edf3;
            border-radius: 16px;
            background: linear-gradient(135deg, #f8fafc, #ffffff);
        }

        .detail-modal-content .detail-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 56px;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #e9f2ff;
            color: #2563eb;
            font-size: 1.35rem;
        }

        .detail-modal-content .detail-section {
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #e9edf3;
            border-radius: 16px;
            background: #fff;
        }

        .detail-modal-content .detail-section-title {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1rem;
            padding-bottom: .65rem;
            border-bottom: 1px solid #edf0f4;
            color: #334155;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .detail-modal-content .detail-section-title i {
            color: #2563eb;
        }

        .detail-modal-content .detail-label {
            display: block;
            margin-bottom: .25rem;
            color: #64748b;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .detail-modal-content .detail-value {
            min-height: 2.25rem;
            padding: .55rem .7rem;
            border: 1px solid #edf0f4;
            border-radius: 10px;
            background: #f8fafc;
            font-size: .88rem;
            font-weight: 600;
        }

        .detail-modal-content .detail-table {
            overflow: hidden;
            border: 1px solid #edf0f4;
            border-radius: 12px;
        }

        .detail-modal-content .detail-table table {
            margin-bottom: 0;
        }

        .detail-modal-content .detail-table th {
            color: #64748b;
            background: #f8fafc;
            font-size: .7rem;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .detail-modal-content .detail-table td {
            vertical-align: middle;
            font-size: .82rem;
        }
    </style>

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="d-flex flex-column h-100 sb-nav-fixed">
    <div id="loading" style="display: none;">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <x-navigation-header />

    <div id="layoutSidenav" class="flex-grow-1">
        <x-navigation-menu />

        <div id="layoutSidenav_content">
            <main class="flex-shrink-0">
                <!-- Contenedor principal con padding -->
                <div class="container-fluid py-4">
                    @yield('content')
                </div>
            </main>

            <x-footer />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>

    @stack('js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('a');
            const forms = document.querySelectorAll('form');

            links.forEach(link => {
                link.addEventListener('click', function() {
                    document.getElementById('loading').style.display = 'block';
                });
            });

            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    document.getElementById('loading').style.display = 'block';
                });
            });
        });
    </script>
</body>

</html>
