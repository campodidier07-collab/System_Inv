@extends('layouts.sidebaradmin')

@section('content')
<!-- Tailwind CDN & Configuration -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    heading: ['Outfit', 'sans-serif'],
                },
                colors: {
                    agro: {
                        50: '#f2fbf5',
                        100: '#e1f6e8',
                        200: '#c4ebd4',
                        300: '#96d8b6',
                        400: '#60bc90',
                        500: '#3ba376',
                        600: '#2b825d',
                        700: '#25684d',
                        800: '#20533f',
                        900: '#1b4435',
                        950: '#0e261d',
                    }
                }
            }
        }
    }
</script>
<link href="https://fonts.googleapis.com/css?family=inter:400,500,600,700|outfit:500,600,700,800" rel="stylesheet" />

<div class="p-6 md:p-8 bg-slate-50 min-h-[calc(100vh-57px)] font-sans antialiased">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight font-heading">Gestión de provedores</h1>
            <p class="text-slate-500 mt-1">Crea, edita y administra los accesos y roles de la plataforma.</p>
        </div>
        <div>
            <button onclick="openModal()" class="inline-flex items-center justify-center gap-2 bg-agro-500 hover:bg-agro-600 text-white font-bold px-5 py-3 rounded-xl shadow-[0_4px_14px_rgba(59,163,118,0.3)] hover:shadow-[0_6px_20px_rgba(59,163,118,0.5)] transition-all transform hover:-translate-y-0.5 active:translate-y-0 duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                </svg>
                Crear provedor
            </button>
        </div>
    </div>

    <!-- Modal Container -->
    <div id="userModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

        <!-- Modal -->
        <div id="modalCard"
            class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl
               overflow-hidden transform scale-95 opacity-0 transition-all duration-300">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-200">

                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Crear proveedor
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Completa la información del proveedor.
                    </p>
                </div>

                <button
                    onclick="closeModal()"
                    class="w-10 h-10 rounded-lg flex items-center justify-center
                       hover:bg-slate-100 transition">

                    <svg class="w-6 h-6 text-slate-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

            <!-- Body -->
            <div class="p-6 max-h-[75vh] overflow-y-auto">

                <!-- AQUÍ VA EL FORMULARIO -->
                <!-- Form -->
                <form method="POST" action="{{ route('provedores.store') }}" class="p-8">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Nombre -->
                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                Nombre del proveedor
                            </label>

                            <input
                                type="text"
                                name="nombre"
                                value="{{ old('nombre') }}"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition @error('nombre') border-red-500 @enderror"
                                placeholder="Empresa ABC SAS">
                            
                            @error('nombre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Nit -->

                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                NIT / Documento
                            </label>

                            <input
                                type="text"
                                name="nit_documento"
                                value="{{ old('nit_documento') }}"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition @error('nit_documento') border-red-500 @enderror"
                                placeholder="900123456">
                            
                            @error('nit_documento')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Teléfono -->

                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                Teléfono
                            </label>

                            <input
                                type="text"
                                name="telefono"
                                value="{{ old('telefono') }}"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition"
                                placeholder="3001234567">

                        </div>

                        <!-- Email -->

                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition @error('email') border-red-500 @enderror"
                                placeholder="correo@empresa.com">
                            
                            @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- Dirección -->

                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                Dirección
                            </label>

                            <input
                                type="text"
                                name="direccion"
                                value="{{ old('direccion') }}"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition"
                                placeholder="Cra 12 #45-78">

                        </div>

                        <!-- Contacto -->

                        <div>

                            <label class="font-semibold text-slate-700 mb-2 block">
                                Persona de contacto
                            </label>

                            <input
                                type="text"
                                name="contacto"
                                value="{{ old('contacto') }}"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3
                               focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition"
                                placeholder="Juan Pérez">

                        </div>

                    </div>

                    <!-- Estado -->

                    <div class="mt-6">

                        <label class="font-semibold text-slate-700 mb-2 block">
                            Estado
                        </label>

                        <select
                            name="estado"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-agro-500 focus:ring-4 focus:ring-agro-100 transition">

                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>

                        </select>

                    </div>

                    <!-- Botones -->

                    <div class="flex justify-end gap-4 mt-10 border-t pt-6">

                        <button
                            type="button"
                            onclick="closeModal()"
                            class="px-8 py-3 rounded-xl border border-slate-300 hover:bg-slate-100 font-semibold transition">

                            Cancelar

                        </button>

                        <button
                            type="submit"
                            class="px-8 py-3 rounded-xl bg-agro-500 hover:bg-agro-600 text-white font-semibold shadow-lg hover:shadow-xl transition">

                            Guardar proveedor

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- Modal Control Script -->
        <script>
            function openModal() {
                const modal = document.getElementById('userModal');
                const card = document.getElementById('modalCard');

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                // Wait a frame to trigger transition
                setTimeout(() => {
                    card.classList.remove('scale-95', 'opacity-0');
                    card.classList.add('scale-100', 'opacity-100');
                }, 10);
            }

            function closeModal() {
                const modal = document.getElementById('userModal');
                const card = document.getElementById('modalCard');

                card.classList.remove('scale-100', 'opacity-100');
                card.classList.add('scale-95', 'opacity-0');

                setTimeout(() => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                }, 300);
            }
        </script>
        @endsection