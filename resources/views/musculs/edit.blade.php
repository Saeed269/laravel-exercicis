<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Múscul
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

                <form action="{{ route('musculs.update', $muscul) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', $muscul->nom) }}"
                               class="w-full border rounded p-2">
                    </div>
                    <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                        Actualitzar
                    </button>
                    <a href="{{ route('musculs.index') }}" class="ml-2 text-gray-500">
                        Cancel·lar
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>