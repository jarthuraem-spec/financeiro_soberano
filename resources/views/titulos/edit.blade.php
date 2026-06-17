<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar — {{ $titulo->descricao }}
            </h2>
            <a href="{{ route('titulos.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Voltar</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @livewire('titulos.form', ['titulo' => $titulo])
        </div>
    </div>
</x-app-layout>
