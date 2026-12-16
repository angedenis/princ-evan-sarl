<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="source-map" content="false">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sogemad Santé</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }
        .content {
            flex: 1;
        }
        .table th {
            white-space: nowrap;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
        }
        .table th.sortable:hover {
            background-color: rgba(0,123,255,0.1);
        }
        .btn-group .btn {
            margin: 0 2px;
            padding: 0.25rem 0.5rem;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0,123,255,0.1);
        }
        .card {
            border: none;
            border-radius: 10px;
        }
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
        }
        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
        }
        .input-group-text {
            border: none;
            background-color: #f8f9fa;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }
        .alert {
            border: none;
            border-radius: 8px;
        }
        .btn-close:focus {
            box-shadow: none;
        }
        .form-select {
            cursor: pointer;
        }
        .btn-outline-primary:hover, .btn-outline-secondary:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-outline-primary:active, .btn-outline-secondary:active {
            transform: translateY(0);
        }

        /* Print styles */
        @media print {
            body {
                background-color: white;
            }
            .navbar, .footer, .btn-group, #searchInput, #filterPrestataire, #refreshBtn, #exportBtn, #printBtn {
                display: none !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .card-header {
                background-color: white !important;
                border-bottom: 1px solid #dee2e6 !important;
            }
            .table {
                border-collapse: collapse !important;
            }
            .table td, .table th {
                border: 1px solid #dee2e6 !important;
            }
            .badge {
                border: 1px solid #dee2e6 !important;
            }
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
        }

    </style>
    <link href="/thm/assets/css/app-loader.css?v={{ time() }}" rel="stylesheet">
</head>
<body>
    <!-- Loading indicator -->
    <div class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="" style="width: 110px; height: 40px; border-radius: 5px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sessions.index') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Sessions
                        </a>
                    </li>
                    <!-- Add more navigation items as needed -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-column flex-sm-row text-center text-sm-start gap-2">
                <p class="mb-0 small text-secondary">&copy; {{ date('Y') }} <strong class="text-dark">Sogemad Santé</strong></p>
                <p class="mb-0 small text-secondary">Tous droits réservés</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Stack for additional scripts -->
    @stack('scripts')

    <!-- Floating SOGEMAD chat button + floating panel -->
    <style>
        /* Floating button */
        #sogemad-btn {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg,#0d6efd,#6610f2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            z-index: 2000;
            cursor: pointer;
            border: none;
        }
        #sogemad-btn .fa-robot { font-size: 20px; }

        /* Floating panel */
        #sogemad-panel {
            position: fixed;
            right: 20px;
            bottom: 90px;
            width: 420px;
            height: 600px;
            max-width: calc(100% - 40px);
            max-height: calc(100% - 120px);
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.25);
            z-index: 2000;
            display: none;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.08);
        }
        #sogemad-panel header {
            height: 48px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding: 0 12px;
            background: linear-gradient(90deg,#f8f9fa,#fff);
            border-bottom: 1px solid rgba(0,0,0,0.04);
        }
        #sogemad-panel header .title { font-weight:600; }
        #sogemad-panel header .controls button { background:transparent; border:none; color:#333; font-size:18px; cursor:pointer; }
        #sogemad-iframe { width:100%; height: calc(100% - 48px); border:0; display:block; }

        /* Small screens: fullscreen panel */
        @media (max-width: 576px) {
            #sogemad-panel { right: 0; bottom: 0; width: 100%; height: 70%; border-radius: 12px 12px 0 0; }
        }
    </style>

    <button id="sogemad-btn" title="Assistant SOGEMAD">
        <i class="fa-solid fa-robot"></i>
    </button>

    <div id="sogemad-panel" role="dialog" aria-modal="false" aria-label="SOGEMAD Chat">
        <header>
            <div class="title">SOGEMAD AI — Chat</div>
            <div class="controls">
                <button id="sogemad-minimize" title="Réduire">—</button>
                <button id="sogemad-close" title="Fermer">✕</button>
            </div>
        </header>
        <iframe id="sogemad-iframe" src="/sogemad_chat.html" title="SOGEMAD Chat"></iframe>
    </div>

    <script>
        (function(){
            const btn = document.getElementById('sogemad-btn');
            const panel = document.getElementById('sogemad-panel');
            const close = document.getElementById('sogemad-close');
            const min = document.getElementById('sogemad-minimize');
            const iframe = document.getElementById('sogemad-iframe');

            function openPanel(){ panel.style.display = 'block'; btn.style.display = 'none'; }
            function closePanel(){ panel.style.display = 'none'; btn.style.display = 'flex'; }
            function minimizePanel(){ panel.style.display = 'none'; btn.style.display = 'flex'; }

            btn.addEventListener('click', openPanel);
            close.addEventListener('click', closePanel);
            min.addEventListener('click', minimizePanel);

            // allow clicking outside panel to close (optional)
            document.addEventListener('click', function(e){
                if(panel.style.display === 'block' && !panel.contains(e.target) && !btn.contains(e.target)){
                    // closePanel(); // commented out to avoid accidental close; uncomment if desired
                }
            });

            // keyboard ESC to close
            document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ closePanel(); } });

            // PostMessage bridge: forward messages from iframe to parent console for debugging
            window.addEventListener('message', function(ev){
                // ignore if no origin check for local development
                // console.debug('SOGEMAD parent received', ev.data);
            });
        })();
    </script>

    <!-- Script pour désactiver les source maps -->
    <script>
        // Désactiver les source maps pour éviter les erreurs 404
        if (typeof window !== 'undefined') {
            // Intercepter les requêtes de source maps
            const originalFetch = window.fetch;
            window.fetch = function(url, options) {
                if (typeof url === 'string' && url.includes('.map')) {
                    console.log('Source map ignorée:', url);
                    return Promise.resolve(new Response('', { status: 404 }));
                }
                return originalFetch.apply(this, arguments);
            };
        }
    </script>

    <script>
        // Show loading indicator on page load
        document.addEventListener('DOMContentLoaded', function() {
            const loading = document.querySelector('.loading');
            loading.classList.add('active');
            setTimeout(() => {
                loading.classList.remove('active');
            }, 500);
        });

        // Show loading indicator on form submissions
        document.addEventListener('submit', function() {
            document.querySelector('.loading').classList.add('active');
        });
    </script>
</body>
</html>
