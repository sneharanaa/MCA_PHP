<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Add Book</h2>
    <form action="/store" method="POST" >
        <!-- cross site  request forgery used for security anauthorize access thi -->
        @csrf 
        Title :
        <input type="text" name="title" >
        <br><br>
        Author :
        <input type="text" name="author" >
        <br><br>
        Price :
        <input type="text" name="price" >
        <br><br>
        <button type="submit">save data</button>
    </form>

    <hr>
    <hr>
    <!-- display data -->
    <h1>Book data</h1>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>title</th>
            <th>author</th>
            <th>price</th>
            <th>Action</th>
        </tr>
        <!-- add loop bcz we have multiple records -->
        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->price }}</td>
            <td>
                <!-- show route no path -->
                <a href="/books/{{$book->id}}">View</a>|
                <!-- edit route no path  -->
                <a href="/books/{{$book->id}}/edit">Edit</a>|
                <!-- delete route no path action ma -->
                <form action="/books/{{$book->id}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are sure you want to delete?')" >Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</body>
</html>