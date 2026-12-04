<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Honey Nut Sell - 100% pure natural honey from Bangladesh. Sundarban, Mustard, Litchi honey delivered to your door.">
    <title>@yield('title', __('messages.site_name')) — {{ __('messages.tagline') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Tailwind CDN with full config -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            honey: {
                                50:'#FFF9EB',100:'#FFEFC8',200:'#FFE08F',300:'#FFCB47',
                                400:'#FFB31F',500:'#F59E0B',600:'#D97706',700:'#B45309',
                                800:'#92400E',900:'#78350F'
                            },
                            cream: {
                                50:'#FDFCFA',100:'#FAF6EE',200:'#F4ECD8',300:'#EBDDB6',
                                400:'#D9BE82',500:'#C9A455'
                            },
                        },
                        fontFamily: {
                            sans: ['Inter', 'system-ui', 'sans-serif'],
                            display: ['Plus Jakarta Sans', 'sans-serif'],
                            bangla: ['Noto Sans Bengali', 'sans-serif'],
                        },
                        boxShadow: {
                            'soft': '0 4px 20px -2px rgba(245, 158, 11, 0.15)',
                            'card': '0 2px 12px -1px rgba(0, 0, 0, 0.06)',
                        },
                    }
                }
            };
        </script>
    @endif

    <!-- Custom styles -->
    <style>
        body { font-family: 'Inter', 'Noto Sans Bengali', system-ui, sans-serif; }
        html[lang="bn"] body, .font-bangla { font-family: 'Noto Sans Bengali', 'Inter', sans-serif; }

        /* Component styles */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.625rem 1.25rem; background: #F59E0B; color: white;
            font-weight: 600; border-radius: 0.5rem; transition: all 0.2s;
            box-shadow: 0 4px 20px -2px rgba(245,158,11,0.15);
        }
        .btn-primary:hover { background: #D97706; }
        .btn-primary:active { transform: scale(0.98); }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.625rem 1.25rem; background: white; color: #B45309;
            font-weight: 600; border-radius: 0.5rem; border: 1px solid #FFCB47;
            transition: all 0.2s;
        }
        .btn-secondary:hover { background: #FAF6EE; }

        .btn-danger {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.625rem 1.25rem; background: #EF4444; color: white;
            font-weight: 600; border-radius: 0.5rem; transition: all 0.2s;
        }
        .btn-danger:hover { background: #DC2626; }

        .btn-ghost {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.5rem 1rem; color: #B45309; font-weight: 500;
            border-radius: 0.5rem; transition: all 0.2s;
        }
        .btn-ghost:hover { background: #FFF9EB; }

        .input-field {
            width: 100%; padding: 0.625rem 1rem; background: white;
            border: 1px solid #E5E7EB; border-radius: 0.5rem; transition: all 0.2s;
            outline: none; font-size: 1rem;
        }
        .input-field:focus {
            border-color: #FFB31F;
            box-shadow: 0 0 0 2px rgba(255, 179, 31, 0.3);
        }

        .card {
            background: white; border-radius: 1rem; overflow: hidden;
            border: 1px solid #F4ECD8; transition: all 0.3s;
            box-shadow: 0 2px 12px -1px rgba(0,0,0,0.06);
        }
        .card-hover:hover {
            box-shadow: 0 4px 20px -2px rgba(245,158,11,0.15);
            transform: translateY(-4px);
        }

        .badge {
            display: inline-flex; align-items: center;
            padding: 0.25rem 0.625rem; font-size: 0.75rem; font-weight: 600;
            border-radius: 9999px;
        }
        .badge-honey { background: #FFEFC8; color: #B45309; }
        .badge-success { background: #D1FAE5; color: #065F46; }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .badge-danger { background: #FEE2E2; color: #991B1B; }
        .badge-info { background: #DBEAFE; color: #1E40AF; }

        .container-x { max-width: 80rem; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; }
        @media (min-width: 640px) { .container-x { padding-left: 1.5rem; padding-right: 1.5rem; } }
        @media (min-width: 1024px) { .container-x { padding-left: 2rem; padding-right: 2rem; } }

        .gradient-honey { background: linear-gradient(135deg, #FFB31F 0%, #F59E0B 50%, #D97706 100%); }
        .gradient-cream { background: linear-gradient(135deg, #FDFCFA 0%, #FAF6EE 100%); }

        .line-clamp-2 {
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-cream-50 text-gray-800 min-h-screen flex flex-col">

    @include('partials.header')

    <!-- Flash messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mx-4 mt-4 max-w-7xl xl:mx-auto flex items-center justify-between text-sm md:text-base">
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mx-4 mt-4 max-w-7xl xl:mx-auto flex items-center justify-between text-sm md:text-base">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
