<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Booking List</h1>
    <a href="/index">Back to Dashboard</a> 
    <hr>
    <form action="/addbook" method="POST">
        @csrf
        Evenet name :
        <input type="text" name="eventname"><br><br>
        equipment name :
        <input type="text" name="eqname"><br><br>
        No of Units :
        <input type="number" name="noofunits"><br><br>
        issue date :
        <input type="date" name="issuedate"><br><br>
        expectedreturn date :
        <input type="date" name="expectedreturndate"><br><br>
        <button type="submit">Add</button>
    </form>
    <hr>
    <table border="2">
        <tr>
             <th>ID</th>
            <th>Event Name</th>
            <th>Equipment</th>
            <th>Units</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Action</th>
        </tr>
        @foreach($booking as $b)
        <tr>
            <td>{{$b->id}}</td>
            <td>{{$b->eventname}}</td>
            <td>{{$b->eqname}}</td>
            <td>{{$b->noofunits}}</td>
            <td>{{$b->issuedate}}</td>
            <td>{{$b->expectedreturndate}}</td>
            <td>
                <a href="/editbooking/{{$b->id}}/edit">Update</a>|
                <form action="/deletebooking/{{$b->id}}" method="POST">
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