<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/store" method="POST">
        @csrf
        equipment name :
        <input type="text" name="eqname"><br><br>
        equipment type :
        <input type="text" name="eqtype"><br><br>
        available units :
        <input type="number" name="availableunits"><br><br>
        condition :
        <select name="condition">
            <option value="">Select condition</option>
            <option value="Good">Good</option>
            <option value="Damage">Damage</option>
            <option value="Average">Average</option>
        </select>
        <button type="submit">Save</button>
    </form>
</body>
</html>