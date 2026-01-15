<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>{{$id}}</h1>
    <h1>{{$code_module}}</h1>
    <h1>{{$titre_module}}</h1>
    <h1>{{$filiere}}</h1>
    <h1>{{$type}}</h1>
    <h1>{{$duree}}</h1>
    <h1>{{$date_examen}}</h1>
    <h1>{{$created_at}}</h1>
    <h1>{{$updated_at}}</h1>
   <form action="{{ route('examen.destroy', $id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
</form>

    <a href="{{route('examen.edit',$id)}}">modify</a>
    <a href="{{route('examen.index')}}">go back</a>
</body>
</html>