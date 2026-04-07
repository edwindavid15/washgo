<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin - WashGo</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .active-nav {
            background-color: rgba(19, 91, 236, 0.1);
            color: #135bec;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <!-- Side Navigation -->
        <aside class="w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col">
            <div class="p-6 flex items-center gap-3">
                <div class="size-10 bg-primary rounded-lg flex items-center justify-center text-white">
                    <span class="material-symbols-outlined">local_car_wash</span>
                </div>
                <div>
                    <h1 class="text-xl font-black tracking-tight text-primary">WashGo</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Panel de Control</p>
                </div>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-2">
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg" href="{{ route('home') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm font-semibold">Inicio</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    href="{{ route('servicios.index') }}">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <span class="text-sm font-semibold">Servicios</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    href="{{ route('empleados.index') }}">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="text-sm font-semibold">Empleados</span>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    href="#">
                    <span class="material-symbols-outlined">directions_car</span>
                    <span class="text-sm font-semibold">Tipos de vehículos</span>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <span class="text-sm font-semibold">Configuración</span>
                </a>
            </nav>
            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-3 p-2">
                    <div class="size-8 rounded-full bg-primary/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-sm">person</span>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold truncate">{{ Auth::user()->nombre }}</p>
                        <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        <a href="{{ route('logout') }}" class="text-xs font-bold text-red-500 hover:underline">Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </aside>
        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col overflow-y-auto">
            <!-- Header -->
            <header
                class="h-16 p-2 border-b border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-0 z-10 px-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-bold">Resumen General</h2>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative group">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                        <input
                            class="pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-lg text-sm w-64 focus:ring-2 focus:ring-primary transition-all"
                            placeholder="Buscar reservas..." type="text" />
                    </div>
                    <button
                        class="size-10 flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full"></span>
                    </button>
                    <div class="size-10 rounded-full bg-cover bg-center border-2 border-primary/20"
                        data-alt="Admin profile picture"
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDWJ8bxdZRalckaHGmwXVflTzxu-DAIyfTmARHh_lO91BDGU9_vv-ZOPdm5x4xlcl7lKjYGyg6e6-wIQarpf5OoXWy2eo0kl3Kx8pWAzHwAsJI2v1nF8e1Hj8MmZu_DbST6vI9aD8HPuYIe7_5X6xAHSmY-UikZvCUElfZKxRhNailPoVTLD3IvxrRlCpz-pJfzbfqXK9KxqqfQ6WuIp2_rCF8fCG_71L1frN7gEHN8yBhQptlFOZrJaXXj3xUXyZKt2zOxLT2Ax7U')">
                    </div>
                </div>
            </header>

            <div class="p-8 space-y-8">
                
                @yield('content')
    
            </div>

        </main>
    </div>

    <script>

        // agregar clase active-nav a los a dentro del nav
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active-nav');
            }
        });

    </script>

</body>

</html>