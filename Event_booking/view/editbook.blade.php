<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/updatebooking/{{$booking->id}}" method="POST">
        @csrf
        @method('PUT')
        Evenet name :
        <input type="text" name="eventname" value="{{$booking->eventname}}"><br><br>
        equipment name :
        <input type="text" name="eqname" value="{{$booking->eqname}}"><br><br>
        No of Units :
        <input type="number" name="noofunits" value="{{$booking->noofunits}}"><br><br>
        issue date :
        <input type="date" name="issuedate" value="{{$booking->issuedate}}"><br><br>
        expectedreturn date :
        <input type="date" name="expectedreturndate" value="{{$booking->expectedreturndate}}"><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>