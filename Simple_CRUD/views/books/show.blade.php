<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- when i click on view button get thisss data -->
<body>
    <h1>Book details</h1>
    <br>
    <p>
        ID :
        {{$book->id}}
    </p>

    <p>
        Title :
        {{$book->title}}
    </p>

    <p>
        Price"
        {{$book->price}}
    </p>

    <a href="/index">Back to Home</a><br><br>
    <a href="/books/{{$book->id}}/edit">update data</a>
</body>
</html>