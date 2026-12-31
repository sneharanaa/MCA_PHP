<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Add Book</h2>
    <!-- aama action ma path je update route banayvu e valo path aavse  -->
    <form action="/books/{{$book->id}}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- ahiya method put aave and delete ma delete -->
        @method('PUT')
        Title :
        <input type="text" name="title" value="{{$book->title}}" >
        <br><br>
        Author :
        <input type="text" name="author" value="{{$book->author}}" >
        <br><br>
        Price :
        <input type="text" name="price"  value="{{$book->price}}">
        <br><br>
        <button type="submit">Update data</button>
    </form>

</body>
</html>