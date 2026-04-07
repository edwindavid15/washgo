@extends('layout')

@section('content')

    <div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white leading-tight">Panel de Control</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Bienvenido de nuevo, aquí está el resumen de hoy
            para <span class="text-primary font-semibold underline underline-offset-4 decoration-primary/30">WashGo
                Central</span>.</p>
    </div>

    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-xl font-bold">Ventas Semanales</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Rendimiento de ingresos por día de la
                    semana</p>
            </div>
            <div class="flex flex-col items-end">
                <p class="text-2xl font-black text-primary">$4,200.50</p>
                <p class="text-xs font-bold text-emerald-600">+5.4% Esta Semana</p>
            </div>
        </div>
        <div class="w-full h-64 flex flex-col gap-6">
            <div class="flex-1 relative">
                <!-- SVG Chart Simulation -->
                <svg class="w-full h-full" preserveaspectratio="none" viewbox="0 0 100 40">
                    <defs>
                        <lineargradient id="chartGradient" x1="0%" x2="0%" y1="0%" y2="100%">
                            <stop offset="0%" style="stop-color:rgba(19, 91, 236, 0.2); stop-opacity:1">
                            </stop>
                            <stop offset="100%" style="stop-color:rgba(19, 91, 236, 0); stop-opacity:0">
                            </stop>
                        </lineargradient>
                    </defs>
                    <!-- Area -->
                    <path d="M0,40 L0,25 C15,22 25,10 40,15 C55,20 75,5 100,10 L100,40 Z" fill="url(#chartGradient)"></path>
                    <!-- Line -->
                    <path d="M0,25 C15,22 25,10 40,15 C55,20 75,5 100,10" fill="none" stroke="#135bec"
                        stroke-linecap="round" stroke-width="1"></path>
                    <!-- Data Points -->
                    <circle cx="0" cy="25" fill="#135bec" r="0.8"></circle>
                    <circle cx="20" cy="18" fill="#135bec" r="0.8"></circle>
                    <circle cx="40" cy="15" fill="#135bec" r="0.8"></circle>
                    <circle cx="60" cy="18" fill="#135bec" r="0.8"></circle>
                    <circle cx="80" cy="8" fill="#135bec" r="0.8"></circle>
                    <circle cx="100" cy="10" fill="#135bec" r="0.8"></circle>
                </svg>
            </div>
            <div class="flex justify-between px-2">
                <p class="text-xs font-bold text-slate-400">Lun</p>
                <p class="text-xs font-bold text-slate-400">Mar</p>
                <p class="text-xs font-bold text-slate-400">Mié</p>
                <p class="text-xs font-bold text-slate-400">Jue</p>
                <p class="text-xs font-bold text-slate-400">Vie</p>
                <p class="text-xs font-bold text-slate-400">Sáb</p>
                <p class="text-xs font-bold text-slate-400">Dom</p>
            </div>
        </div>
    </div>

@endsection