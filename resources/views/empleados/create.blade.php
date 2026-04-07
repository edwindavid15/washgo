@extends('layout')

@section('content')

    <div>
        <a href="{{ route('empleados.index') }}" class="inline-block bg-primary float-end text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Empleados</a>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white leading-tight">Nuevo empleado</h1>
    </div>

    <div>
        <form method="post" action="{{ route('empleados.store') }}">
            @csrf

            <div class="bg-white dark:bg-slate-900 p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
                <div>
                    <label for="nombre" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nombre</label>
                    <input type="text" autofocus name="nombre" id="nombre" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                <div>
                    <label for="telefono" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Telefono</label>
                    <input type="number" name="telefono" id="telefono" step="0.01" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input type="text" name="email" id="email" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                </div>
                <div>
                    <label for="direccion" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Dirección</label>
                    <input type="text" name="direccion" id="direccion" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">
                     </div>

                <div>
                    <label for="foto" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Foto</label>
                    <input type="text" name="foto" id="foto" 
                        class="mt-1 block w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm">

                    </div>

                <button type="submit"
                    class="inline-block bg-primary float-right text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary/80 transition-colors">Guardar</button>
        </form>
    </div>

@endsection