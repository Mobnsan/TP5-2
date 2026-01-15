<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{route('examen.store')}}" method="post">
        @csrf
        <label for="">code_module</label>
        <input type="text" name="code_module"><br>
        <label for="">titre_module</label>
        <input type="text" name="titre_module"><br>
        <label for="">filiere</label>
        <select name="filiere">
            <option value="Développement Web">Développement Web</option>
            <option value="Réseaux">Réseaux</option>
            <option value="Gestion">Gestion</option>
        </select><br>
        <label for="">type</label>
        <select name="type" >
            <option value="théorique">théorique</option>
            <option value="pratique">pratique</option>
            <option value="synthèse">synthèse</option>
        </select><br>
        <label for="">duree</label>
        <input type="text" name="duree"><br>
        <label for="">date_examen</label>
        <input type="text" name="date_examen"><br>
        <input type="submit" value="add">
    </form>
    <a href="route('examen.index')">go back</a>
</body>
</html>