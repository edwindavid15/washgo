@extends('layout')

@section('content')

    <div>
        <a href="{{ route('servicios.index') }}" class="inline-block bg-primary float-end text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Servicios</a>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white leading-tight">Editar servicio</h1>
    </div>

    <div>
        <form method="post" action="{{ route('servicios.update', $servicio->id) }}">
            @method('PUT')
            @csrf

            <div class="bg-white dark:bg-slate-900 p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
                <div>
                    <label for="descripcion" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Descripción</label>
                    <input type="text" autofocus name="descripcion" id="descripcion" required value = "{{ $servicio->descripcion }}"
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                <div>
                    <label for="precio" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Precio</label>
                    <input type="number" name="precio" id="precio" step="0.01" required value = "{{ $servicio->precio }}"
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                <div>
                    <label for="tiempo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tiempo (minutos)</label>
                    <input type="number" name="tiempo" id="tiempo" required value = "{{ $servicio->tiempo }}"
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                
                
                
                <button type="submit"
                    class="inline-block bg-primary float-right text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Guardar</button>
        </form>
    </div>

@endsection