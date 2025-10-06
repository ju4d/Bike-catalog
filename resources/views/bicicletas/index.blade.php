@extends('layouts.app')

@section('title', 'Catálogo de Bicicletas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Catálogo de Bicicletas</h1>
        <p class="text-gray-600">Encuentra la bicicleta perfecta para ti</p>
    </div>

    <div class="bg-gray-400 rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('bicicletas.index') }}" class="space-y-4">
            <div>
                <label for="buscar" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-2"></i>Buscar
                </label>
                <input
                    type="text"
                    name="buscar"
                    id="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar por nombre, marca o descripción..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="tipo" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-bicycle mr-2"></i>Tipo
                    </label>
                    <select
                        name="tipo"
                        id="tipo"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Todos los tipos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="marca" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2"></i>Marca
                    </label>
                    <select
                        name="marca"
                        id="marca"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Todas las marcas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca }}" {{ request('marca') == $marca ? 'selected' : '' }}>
                                {{ $marca }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="precio_min" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-2"></i>Precio Mín.
                    </label>
                    <input
                        type="number"
                        name="precio_min"
                        id="precio_min"
                        value="{{ request('precio_min') }}"
                        placeholder="0"
                        min="0"
                        step="100"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="precio_max" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-2"></i>Precio Máx.
                    </label>
                    <input
                        type="number"
                        name="precio_max"
                        id="precio_max"
                        value="{{ request('precio_max') }}"
                        placeholder="99999"
                        min="0"
                        step="100"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="disponible" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-check-circle mr-2"></i>Disponibilidad
                    </label>
                    <select
                        name="disponible"
                        id="disponible"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">Todas</option>
                        <option value="si" {{ request('disponible') == 'si' ? 'selected' : '' }}>Disponibles</option>
                        <option value="no" {{ request('disponible') == 'no' ? 'selected' : '' }}>No disponibles</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="bg-red-900 hover:bg-red-950 text-white font-semibold px-6 py-2 rounded-lg transition duration-200"
                >
                    <i class="fas fa-filter mr-2"></i>Aplicar Filtros
                </button>
                <a
                    href="{{ route('bicicletas.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition duration-200"
                >
                    <i class="fas fa-times mr-2"></i>Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <div class="mb-6">
        <p class="text-gray-600">
            Se encontraron <span class="font-bold text-red-900">{{ $bicicletas->total() }}</span> bicicletas
        </p>
    </div>

    @if($bicicletas->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($bicicletas as $bicicleta)
                <div class="bg-gray-400 rounded-lg shadow-xs overflow-hidden hover:shadow-xl transition duration-600">
                    <div class="relative h-64 bg-gray-200">
                        <img
                            src="{{ $bicicleta->imagen }}"
                            alt="{{ $bicicleta->nombre }}"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute top-4 right-4">
                            @if($bicicleta->disponible)
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check mr-1"></i>Disponible
                                </span>
                            @else
                                <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-times mr-1"></i>No disponible
                                </span>
                            @endif
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-red-900 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $bicicleta->tipo }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="mb-2">
                            <span class="text-sm text-gray-500">{{ $bicicleta->marca }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $bicicleta->nombre }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $bicicleta->descripcion }}</p>

                        <div class="flex items-center gap-4 mb-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-2"></i>
                                {{ $bicicleta->velocidades }} vel.
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-palette mr-2"></i>
                                {{ $bicicleta->color }}
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-red-900">
                                    ${{ number_format($bicicleta->precio, 2) }}
                                </span>
                                <span class="text-gray-500 text-sm">MXN</span>
                            </div>
                            <a
                                href="{{ route('bicicletas.show', $bicicleta->id) }}"
                                class="bg-red-900 hover:bg-red-950 text-white font-semibold px-4 py-2 rounded-lg transition duration-200"
                            >
                                Ver detalles
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $bicicletas->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">No se encontraron bicicletas</h3>
            <p class="text-gray-600 mb-6">Intenta ajustar los filtros de búsqueda</p>
            <a
                href="{{ route('bicicletas.index') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition duration-200"
            >
                Ver todas las bicicletas
            </a>
        </div>
    @endif
</div>
@endsection
