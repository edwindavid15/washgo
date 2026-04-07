<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>WashGo - Join the Clean Car Club</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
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
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-[#111318] antialiased">
    <div class="flex min-h-screen w-full">
        <!-- Left Panel: Branding & Visuals -->
        <div class="hidden lg:flex lg:w-[40%] relative overflow-hidden bg-primary items-center justify-center p-12">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 z-0 bg-cover bg-center opacity-40 mix-blend-overlay"
                data-alt="Professional car detailing service in a bright garage" style="background-image: url('');">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent z-10"></div>
            <div class="relative z-20 flex flex-col gap-8 max-w-md">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white rounded-lg shadow-lg">
                        <span class="material-symbols-outlined text-primary text-3xl">local_car_wash</span>
                    </div>
                    <h1 class="text-white text-3xl font-black tracking-tight">WashGo</h1>
                </div>
                <div class="space-y-4">
                    <h2 class="text-white text-5xl font-extrabold leading-tight tracking-tight">
                        Shiny Cars,<br />Happy Drivers.
                    </h2>
                    <p class="text-white/80 text-lg font-medium leading-relaxed">
                        Join over 50,000 drivers who trust WashGo for professional, eco-friendly car care on demand.
                    </p>
                </div>
                <div class="flex flex-col gap-6 pt-8 border-t border-white/20">
                    <div class="flex items-center gap-4 text-white">
                        <span class="material-symbols-outlined bg-white/10 p-2 rounded-full">schedule</span>
                        <p class="font-medium text-sm">Book in under 60 seconds</p>
                    </div>
                    <div class="flex items-center gap-4 text-white">
                        <span class="material-symbols-outlined bg-white/10 p-2 rounded-full">verified_user</span>
                        <p class="font-medium text-sm">Certified professional detailers</p>
                    </div>
                    <div class="flex items-center gap-4 text-white">
                        <span class="material-symbols-outlined bg-white/10 p-2 rounded-full">eco</span>
                        <p class="font-medium text-sm">100% Waterless &amp; eco options</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Panel: Registration Form -->
        <div
            class="flex-1 flex flex-col items-center justify-center bg-white dark:bg-background-dark p-6 md:p-12 lg:p-20 overflow-y-auto">
            <div class="w-full max-w-[480px] space-y-8">
                <!-- Header & Mobile Logo -->
                <div class="space-y-2">
                    <div class="lg:hidden flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-primary text-2xl font-bold">local_car_wash</span>
                        <span class="text-xl font-black tracking-tight">WashGo</span>
                    </div>
                    <h3 class="text-3xl font-bold tracking-tight text-[#111318] dark:text-white">Create your account
                    </h3>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">Start your journey to a cleaner car today.
                    </p>
                </div>
                <!-- Registration Form -->
                <form class="space-y-6" method="post" action="{{ route('register-user') }}">

                    @csrf

                    <!-- Input Fields -->
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 gap-4">
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Full
                                    Name</span>
                                <div class="mt-1 relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                        <span class="material-symbols-outlined text-xl">person</span>
                                    </span>
                                    <input name="nombre"
                                        class="block w-full pl-10 pr-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 placeholder:text-slate-400 text-slate-900 dark:text-white"
                                        placeholder="John Doe" type="text" />
                                </div>
                            </label>
                        </div>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Email
                                Address</span>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <span class="material-symbols-outlined text-xl">mail</span>
                                </span>
                                <input name="email"
                                    class="block w-full pl-10 pr-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 placeholder:text-slate-400 text-slate-900 dark:text-white"
                                    placeholder="name@example.com" type="email" />
                            </div>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Phone
                                Number</span>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <span class="material-symbols-outlined text-xl">phone_iphone</span>
                                </span>
                                <input name="telefono"
                                    class="block w-full pl-10 pr-4 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 placeholder:text-slate-400 text-slate-900 dark:text-white"
                                    placeholder="+1 (555) 000-0000" type="tel" />
                            </div>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Password</span>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <span class="material-symbols-outlined text-xl">lock</span>
                                </span>
                                <input name="password"
                                    class="block w-full pl-10 pr-12 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition duration-200 placeholder:text-slate-400 text-slate-900 dark:text-white"
                                    placeholder="••••••••" type="password" />
                                <button
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-primary transition"
                                    type="button">
                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                </button>
                            </div>
                            <div class="mt-2 flex gap-1">
                                <div class="h-1 flex-1 rounded-full bg-primary/20"></div>
                                <div class="h-1 flex-1 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                <div class="h-1 flex-1 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                <div class="h-1 flex-1 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                            </div>
                            <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400 mt-1">At least 8
                                characters</p>
                        </label>
                    </div>
                    <!-- Terms -->
                    <div class="flex items-start gap-3">
                        <input
                            class="mt-1 size-4 text-primary focus:ring-primary border-slate-300 rounded cursor-pointer"
                            type="checkbox" />
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            I agree to the <a class="text-primary font-semibold hover:underline" href="#">Terms of
                                Service</a> and <a class="text-primary font-semibold hover:underline" href="#">Privacy
                                Policy</a>.
                        </p>
                    </div>
                    <!-- Submit Button -->
                    <button
                        class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-primary/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2"
                        type="submit">
                        Create Account
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <!-- Divider -->
                    
                </form>
                <!-- Footer Link -->
                <p class="text-center text-slate-600 dark:text-slate-400 font-medium">
                    Ya tienes cuenta?
                    <a class="text-primary font-bold hover:underline ml-1" href="{{ route('login') }}">Ingresa aquí</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>