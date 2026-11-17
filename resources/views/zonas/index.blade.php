<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Zonas</title>
</head>
<body>
    <h2>Zonas</h2>
    <table>
        <thead>
            <th>CODIGO</th>
            <th>NOMBRE</th>
        </thead>
        <tbody>
            @foreach ($zonas as $zona)
                <tr>
                    <td>{{$zona->cod_zona}}</td>
                    <td>{{$zona->nom_zona}}</td>
                </tr>
                
            @endforeach
        </tbody>
    </table>
</body>
</html>