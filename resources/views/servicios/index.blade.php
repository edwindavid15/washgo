@extends('layout')

@section('content')

    <div>
        <a href="{{ route('servicios.create') }}" class="inline-block bg-primary float-end text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Agregar Servicio</a>
        <a href="{{ route('servicios.papelera') }}" class="inline-block bg-primary float-end text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Papelera</a>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white leading-tight">Servicios</h1>
         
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
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">Descripción</th>
                    <th class="py-3 px-4">Precio</th>
                    <th class="py-3 px-4">Tiempo</th>
                    <th class="py-3 px-4">Accion</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($servicios as $servicio)
                    <tr class="border-b border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <td class="py-3 px-4">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4">{{ $servicio->descripcion }}</td>
                        <td class="py-3 px-4">$ {{ number_format($servicio->precio, 2) }}</td>
                        <td class="py-3 px-4">{{ $servicio->tiempo }} min</td>
                        <td>
                            <a href="{{ route('servicios.edit', $servicio->id) }}" class="text-blue-500 hover:text-blue-700" ><span class="material-symbols-outlined">edit</span></a>
                           <form action="{{ route('servicios.destroy', $servicio->id) }}" method="post" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('¿Estás seguro de que deseas eliminar este servicio?')">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    


    

@endsection