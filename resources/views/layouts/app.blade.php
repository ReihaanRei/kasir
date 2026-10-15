<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Ini Jajans')</title>

    @vite('resources/css/app.css')

    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #E63946;
            border-radius: 10px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 1.25rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            border: 1px solid rgba(255,255,255,0.6);
        }
        .btn-hover {
            transition: all 0.2s ease;
        }
        .btn-hover:active, .btn-hover:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(230, 57, 70, 0.25);
        }

        /* Touch friendly defaults */
        button, a, input, select, textarea {
            touch-action: manipulation;
        }
        
        .touch-target {
            min-height: 44px;
            min-width: 44px;
        }

        /* Custom scrollbar for tables */
        .table-responsive-scroll::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .table-responsive-scroll::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 8px;
        }
        .table-responsive-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#FFF9EF] via-[#FFF3E0] to-[#FFE6C9] min-h-screen text-gray-800" style="overflow-x: clip;">
    <div class="flex flex-col lg:flex-row min-h-screen relative">
        <x-sidebar />

        <main class="flex-1 min-w-0 p-3 sm:p-5 md:p-6 lg:p-8 w-full max-w-full overflow-x-hidden">
            @yield('content')
        </main>
    </div>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        @if (session('success'))
            Toastify({
                text: {!! json_encode(session('success')) !!},
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #10B981, #059669)",
                    borderRadius: "12px",
                    fontWeight: "600",
                    fontSize: "14px",
                    boxShadow: "0 10px 15px -3px rgba(16, 185, 129, 0.3)"
                }
            }).showToast();
        @endif

        @if (session('error'))
            Toastify({
                text: {!! json_encode(session('error')) !!},
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #EF4444, #DC2626)",
                    borderRadius: "12px",
                    fontWeight: "600",
                    fontSize: "14px",
                    boxShadow: "0 10px 15px -3px rgba(239, 68, 68, 0.3)"
                }
            }).showToast();
        @endif
    </script>
    @yield('scripts')
</body>
</html>