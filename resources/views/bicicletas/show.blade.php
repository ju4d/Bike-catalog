@extends('layouts.app')

@section('title', $bicicleta->nombre . ' - Catálogo de Bicicletas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li>
                <a href="{{ route('bicicletas.index') }}" class="hover:text-red-900">
                    <i class="fas fa-home"></i> Inicio
                </a>
            </li>
            <li><i class="fas fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-semibold">{{ $bicicleta->nombre }}</li>
        </ol>
    </nav>

    <div class="bg-gray-400 rounded-lg shadow-lg overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
            <div>
                <div class="relative">
                    <img
                        src="{{ $bicicleta->imagen }}"
                        alt="{{ $bicicleta->nombre }}"
                        class="w-full h-96 object-cover rounded-lg shadow-md"
                    >
                    <div class="absolute top-4 right-4">
                        @if($bicicleta->disponible)
                            <span class="bg-red-900 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                <i class="fas fa-check mr-1"></i>Disponible
                            </span>
                        @else
                            <span class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                <i class="fas fa-times mr-1"></i>No disponible
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mt-6">
                    <div class="bg-gray-200 rounded-lg p-4 text-center">
                        <i class="fas fa-certificate text-red-900 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-600">Garantía</p>
                        <p class="font-bold text-gray-900">2 años</p>
                    </div>
                    <div class="bg-gray-200 rounded-lg p-4 text-center">
                        <i class="fas fa-truck text-red-900 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-600">Envío</p>
                        <p class="font-bold text-gray-900">Gratis</p>
                    </div>
                    <div class="bg-gray-200 rounded-lg p-4 text-center">
                        <i class="fas fa-tools text-red-900 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-600">Servicio</p>
                        <p class="font-bold text-gray-900">Incluido</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-gray-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $bicicleta->tipo }}
                    </span>
                    <span class="text-gray-500 text-sm">{{ $bicicleta->marca }}</span>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $bicicleta->nombre }}</h1>

                <div class="mb-6">
                    <span class="text-4xl font-bold text-red-900">${{ number_format($bicicleta->precio, 2) }}</span>
                    <span class="text-gray-500 text-lg ml-2">MXN</span>
                </div>

                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Descripción</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $bicicleta->descripcion }}</p>
                </div>

                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Especificaciones</h2>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between py-3 border-b border-gray-200">
                            <div class="flex items-center">
                                <i class="fas fa-tag text-red-900 w-6"></i>
                                <span class="text-gray-700 ml-3">Marca</span>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $bicicleta->marca }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-200">
                            <div class="flex items-center">
                                <i class="fas fa-bicycle text-red-900 w-6"></i>
                                <span class="text-gray-700 ml-3">Tipo</span>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $bicicleta->tipo }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-200">
                            <div class="flex items-center">
                                <i class="fas fa-palette text-red-900 w-6"></i>
                                <span class="text-gray-700 ml-3">Color</span>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $bicicleta->color }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-200">
                            <div class="flex items-center">
                                <i class="fas fa-cog text-red-900 w-6"></i>
                                <span class="text-gray-700 ml-3">Velocidades</span>
                            </div>
                            <span class="font-semibold text-gray-900">{{ $bicicleta->velocidades }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-red-900 w-6"></i>
                                <span class="text-gray-700 ml-3">Estado</span>
                            </div>
                            <span class="font-semibold {{ $bicicleta->disponible ? 'text-red-900' : 'text-blue-600' }}">
                                {{ $bicicleta->disponible ? 'Disponible' : 'No disponible' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    @if($bicicleta->disponible)
                        <button class="w-full bg-red-900 hover:bg-red-950 text-white font-bold py-4 px-6 rounded-lg transition duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-shopping-cart mr-2"></i>Agregar al carrito
                        </button>
                        <button class="w-full bg-red-800 hover:bg-red-900 text-white font-bold py-4 px-6 rounded-lg transition duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-bolt mr-2"></i>Comprar ahora
                        </button>
                    @else
                        <button class="w-full bg-red-900 text-white font-bold py-4 px-6 rounded-lg cursor-not-allowed" disabled>
                            <i class="fas fa-times-circle mr-2"></i>No disponible
                        </button>
                    @endif

                    <a
                        href="{{ route('bicicletas.index') }}"
                        class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-4 px-6 rounded-lg transition duration-200 text-center"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>Volver al catálogo
                    </a>
                </div>

                <div class="mt-8 bg-gray-100 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">
                        <i class="fas fa-info-circle text-red-900 mr-2"></i>¿Necesitas ayuda?
                    </h3>
                    <p class="text-sm text-gray-700">
                        Contáctanos al <span class="font-bold">33-1234-5678</span> o visita nuestra tienda física.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-8 border-t border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Características destacadas</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-red-900 text-white">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Durabilidad</h3>
                        <p class="text-sm text-gray-600">Materiales de alta calidad garantizados</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-red-900 text-white">
                            <i class="fas fa-leaf text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Ecológico</h3>
                        <p class="text-sm text-gray-600">Transporte sustentable y limpio</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-red-900 text-white">
                            <i class="fas fa-wrench text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Mantenimiento</h3>
                        <p class="text-sm text-gray-600">Servicio técnico incluido primer año</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-red-900 text-white">
                            <i class="fas fa-star text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Calidad</h3>
                        <p class="text-sm text-gray-600">Productos certificados internacionalmente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
