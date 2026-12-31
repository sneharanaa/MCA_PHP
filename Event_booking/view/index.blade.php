<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Event Equipment booking system</h1>
    <a href="/add">Add Equipment</a> ||
    <a href="/booking">Manage Booking</a> ||
    <a href="/logout">Logout</a>

    <hr>

    <table border="2">
        <tr>
            <th>ID</th>
            <th>Equipment Name</th>
            <th>Equipment Type</th>
            <th>Available Units</th>
            <th>Condition</th>
            <th>Action</th>
        </tr>
        @foreach($equipment as $e)
        <tr>
            <td>{{$e->id}}</td>
            <td>{{$e->eqname}}</td>
            <td>{{$e->eqtype}}</td>
            <td>{{$e->availableunits}}</td>
            <td>{{$e->condition}}</td>
            <td>
                <a href="/equipment/{{$e->id}}/edit">Update</a> |
                <form action="/equipment/{{$e->id}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>