<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Examen</title>
</head>
<body>

    <form action="{{ route('examen.update', $id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="code_module">Code Module</label>
        <input type="text" name="code_module" value="{{ $code_module }}"><br>

        <label for="titre_module">Titre Module</label>
        <input type="text" name="titre_module" value="{{ $titre_module }}"><br>

        <label for="filiere">Filière</label>
        <select name="filiere">
            <option value="Développement Web" {{ $filiere == 'Développement Web' ? 'selected' : '' }}>Développement Web</option>
            <option value="Réseaux" {{ $filiere == 'Réseaux' ? 'selected' : '' }}>Réseaux</option>
            <option value="Gestion" {{ $filiere == 'Gestion' ? 'selected' : '' }}>Gestion</option>
        </select><br>

        <label for="type">Type</label>
        <select name="type">
            <option value="théorique" {{ $type == 'théorique' ? 'selected' : '' }}>Théorique</option>
            <option value="pratique" {{ $type == 'pratique' ? 'selected' : '' }}>Pratique</option>
            <option value="synthèse" {{ $type == 'synthèse' ? 'selected' : '' }}>Synthèse</option>
        </select><br>

        <label for="duree">Durée</label>
        <input type="number" name="duree" value="{{ $duree }}"><br>

        <label for="date_examen">Date Examen</label>
        <input type="date" name="date_examen" value="{{ $date_examen }}"><br>

        <input type="submit" value="Modify">
    </form>

    <a href="{{ route('examen.index') }}">Go back</a>

</body>
</html>
