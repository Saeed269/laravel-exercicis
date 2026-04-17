<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Exercici
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('exercicis.update', $exercici) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', $exercici->nom) }}"
                               class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Múscul</label>
                        <select name="muscul_id" class="w-full border rounded p-2">
                            <option value="">-- Selecciona un múscul --</option>
                            @foreach($musculs as $muscul)
                                <option value="{{ $muscul->id }}"
                                    {{ old('muscul_id', $exercici->muscul_id) == $muscul->id ? 'selected' : '' }}>
                                    {{ $muscul->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Series</label>
                        <input type="number" name="series" value="{{ old('series', $exercici->series) }}"
                               min="1" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Repeticions</label>
                        <input type="number" name="repeticions" value="{{ old('repeticions', $exercici->repeticions) }}"
                               min="1" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Descripció</label>
                        <textarea name="descripcio" class="w-full border rounded p-2"
                                  rows="3">{{ old('descripcio', $exercici->descripcio) }}</textarea>
                    </div>
                    <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                        Actualitzar
                    </button>
                    <a href="{{ route('exercicis.index') }}" class="ml-2 text-gray-500">
                        Cancel·lar
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>