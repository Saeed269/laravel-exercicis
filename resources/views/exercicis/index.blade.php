<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Els meus Exercicis
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex gap-2 mb-4">
                    <a href="{{ route('exercicis.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                        Nou Exercici
                    </a>
                    <a href="{{ route('musculs.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Gestionar Músculs
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 text-green-600">{{ session('success') }}</div>
                @endif

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Nom</th>
                            <th class="p-2 text-left">Múscul</th>
                            <th class="p-2 text-left">Series</th>
                            <th class="p-2 text-left">Repeticions</th>
                            <th class="p-2 text-left">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exercicis as $exercici)
                            <tr class="border-t">
                                <td class="p-2">{{ $exercici->nom }}</td>
                                <td class="p-2">{{ $exercici->muscul->nom }}</td>
                                <td class="p-2">{{ $exercici->series }}</td>
                                <td class="p-2">{{ $exercici->repeticions }}</td>
                                <td class="p-2 flex gap-2">
                                    <a href="{{ route('exercicis.edit', $exercici) }}" class="text-blue-500">Editar</a>
                                    <form action="{{ route('exercicis.destroy', $exercici) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500"
                                            onclick="return confirm('Eliminar?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
