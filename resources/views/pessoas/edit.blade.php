<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Pessoa &mdash; {{ $pessoa->nome_exibicao }}
            </h2>
            <a href="{{ route('pessoas.index') }}" class="text-sm text-indigo-600 hover:underline">
                &larr; Voltar à listagem
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @livewire('pessoas.form', ['pessoa' => $pessoa])
        </div>
    </div>
</x-app-layout>
