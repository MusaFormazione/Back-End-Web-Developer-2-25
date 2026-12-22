<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Home</h1>


    {{-- Questo è un commento di blade --}}

    {{-- La direttiva sottostante serve ad aprire il tag di php.
    è un accesso rapido e pulito per scrivere php direttamente in blade, MA DOVRESTI EVITARLA IL PIù POSSIBILE --}}
    @php
        $userRole = 'customer';
    @endphp


    @if($userRole === 'admin')
        <h3>Ruolo: Amministratore </h3>
    @elseif($userRole === 'customer')
        <h3>Ruolo: cliente </h3>
    @endif

</body>
</html>