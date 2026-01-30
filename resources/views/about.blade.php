<x-app-layout>
    <div class="max-w-4x1 mx-auto px-4">
    <h1 class="text-3x1 font-bold mb-4">About Page</h1>
    <h2>Hola desde el controlador de PostController</h2>
    <h3>El valor ingresado del parametro es {{$parametro}}</h3>
    <x-alert2 type="Warning" class="mb-4">

        <x-slot name="title">Título de la alerta</x-slot>
        Este es un mensaje de Alerta personalizado
    </x-alert2>
    <p>Hola mundo</p>

    <x-button type='success' id='success'>Boton de Inicio</x-button>
    <x-button type='danger' id='danger'>Boton de Danger</x-button>
    <x-button type='warning' id='warning'>Boton de Warning</x-button>
    </div>
    
    @if (!empty($nombre))
        <h4>El nombre ingresado es: {{$nombre}}</h4>
    @endif
</x-app-layout>
