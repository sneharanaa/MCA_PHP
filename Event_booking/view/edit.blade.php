<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/equipment/{{$equipment->id}}" method="POST">
        @csrf
        @method('PUT')
        equipment name :
        <input type="text" name="eqname" value="{{$equipment->eqname}}"><br><br>
        equipment type :
        <input type="text" name="eqtype" value="{{$equipment->eqtype}}"><br><br>
        available units :
        <input type="number" name="availableunits" value="{{$equipment->availableunits}}"><br><br>
        condition :
        <select name="condition">
            <option value="">Select condition</option>
            <option value="Good {{$equipment->condition == 'Good' ? 'selected' : ''}}">Good</option>
            <option value="Damage {{$equipment->condition == 'Damage' ? 'selected' : ''}}">Damage</option>
            <option value="Average {{$equipment->condition == 'Average' ? 'selected' : ''}}">Average</option>
        </select>
        <button type="submit">Update</button>
    </form>
</body>
</html>