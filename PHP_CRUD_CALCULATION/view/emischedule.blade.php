<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="2">
        <tr>
            <th>Month</th>
            <th>Interest</th>
            <th>Principal</th>
            <th>Remaining princiopal</th>
        </tr>
        @foreach($schedule as $s)
        <tr>
            <td>{{$s->month}}</td>
            <td>{{$s->interest_component}}</td>
            <td>{{$s->principal_component}}</td>
            <td>{{$s->remaining_principal}}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>