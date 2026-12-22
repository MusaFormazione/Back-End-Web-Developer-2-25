<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <table>
        <tr>
            <th>gusto</th>
            <th>prezzo</th>
            <th>disponibile</th>
        </tr>
        @foreach($pizze as $pizza)
        <tr>
            <td>{{$pizza['gusto']}}</td>
            <td>{{$pizza['prezzo']}}€</td>
            <td>{{$pizza['disponibile'] ? 'si' : 'no'}}</td>
        </tr>
        @endforeach
    </table>
    
</body>
</html>