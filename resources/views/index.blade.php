<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="{{route('examen.create')}}">add</a>
    <table border='1'>
        <thead>
            <tr>
                <td>id</td>
                <td>code_module</td>
                <td>titre_module</td>
                <td>filiere</td>
                <td>type</td>
                <td>duree</td>
                <td>date_examen</td>
                <td>created_at</td>
                <td>updated_at</td>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $one)
            <tr>
                <td><a href="{{route('examen.show',$one['id'])}}">{{$one['id']}}</a></td>
                <td>{{$one['code_module']}}</td>
                <td>{{$one['titre_module']}}</td>
                <td>{{$one['filiere']}}</td>
                <td>{{$one['type']}}</td>
                <td>{{$one['duree']}}</td>
                <td>{{$one['date_examen']}}</td>
                <td>{{$one['created_at']}}</td>
                <td>{{$one['updated_at']}}</td>  
            </tr>
            
            @endforeach
        </tbody>
    </table>
</body>
</html>