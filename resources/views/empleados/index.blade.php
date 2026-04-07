@extends('layout')

@section('content')

    <div>
        <a href="{{ route('empleados.create') }}" class="inline-block bg-primary float-end text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Agregar Empleado</a>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white leading-tight">Empleados</h1>

        @if(session('success'))
            <div class="mt-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

    </div>

    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
        
        <table class="w-full table-auto">
            <thead>
                <tr class="text-left text-sm font-semibold text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-800">
                    <th class="py-3 px-4">id</th>
                    <th class="py-3 px-4">Nombre</th>
                    <th class="py-3 px-4">Telefono</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Direccion</th>
                    <th class="py-3 px-4">Foto</th>
                </tr>
            </thead>
            <tbody>
                
                @foreach ($empleados as $empleado)
                    <tr class="border-b border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <td class="py-3 px-4">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4">{{ $empleado->nombre }}</td>
                        <td class="py-3 px-4">{{ $empleado->telefono }}</td>
                        <td class="py-3 px-4">{{ $empleado->email }}</td>
                        <td class="py-3 px-4">{{ $empleado->direccion }}</td>
                        <td class="py-3 px-4">{{ $empleado->foto }}</td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

@endsection