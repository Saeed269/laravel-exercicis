<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Músculs
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">


                <a href="{{ route('musculs.create') }}"
                   class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                    Nou Múscul
                </a>

                @if(session('success'))
                    <div class="mb-4 text-green-600">{{ session('success') }}</div>
                @endif

                <table class="w-full mt-4 border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Nom</th>
                            <th class="p-2 text-left">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($musculs as $muscul)
                        <tr class="border-t">
                            <td class="p-2">{{ $muscul->nom }}</td>
                            <td class="p-2">
                                <a href="{{ route('musculs.edit', $muscul) }}"
                                   class="text-blue-500 mr-2">Editar</a>
                                <form action="{{ route('musculs.destroy', $muscul) }}"
                                      method="POST" class="inline">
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