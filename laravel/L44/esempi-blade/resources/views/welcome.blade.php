<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @fonts

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="">

    <h1>Esempi con direttive blade</h1>

    {{-- Questo è un commento in blade --}}

    <h2>Direttive condizionali</h2>

    @php
        $userRole = 'admin';
    @endphp

    @if ($userRole === 'admin')
        <h3>Ruolo: Admin</h3>
    @elseif($userRole === 'customer')
        <h3>Ruolo: Cliente</h3>
    @else
        <h3>Utente non loggato</h3>
    @endif



    @php
        $name = 'Mario';
        $carrello = [];
    @endphp
    
    @isset($name)
        <p>{{$name}}</p>
    @endisset

    @empty($carrello)
        <p>Il carrello è vuoto</p>
    @endempty

    <h2>Direttive loop</h2>

    @php
        $tasks = ['Scrivere il codice','Testare l\'app', 'fare il deploy'];
    @endphp

    <h3>Elenco attività da svolgere</h3>

    <ul>
        @foreach ( $tasks as $t )
            <li>- {{$t}}</li>
        @endforeach
    </ul>

    <h3>Ciclo con forelse</h3>

    @php
        $carrello = ['elemento1','elemento2','elemento3'];
    @endphp

    {{-- @forelse:
    Struttura ciclica ibridata con una struttura condizionale che gestisce anche un output alternativo in caso di array vuoto --}}

    <ul>
        @forelse ($carrello as  $elem)
            <li>- {{$elem}}</li>
        @empty
            <li>Carrello vuoto</li>
        @endforelse
    </ul>

    <h3>Includere altre view</h3>

    @include('partials.titolo')


</body>

</html>
