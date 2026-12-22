<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    @php
        $pizze = [
            [
                "gusto" => "Margherita",
                "prezzo" => 5,
                "disponibile" => true
            ],
            [
                "gusto" => "Diavola",
                "prezzo" => 1,
                "disponibile" => true
            ]
        ]
    @endphp

    @each('partials.single-pizza',$pizze,'pizza')

</body>
</html>