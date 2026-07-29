<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Créer un tiquet</h1>
    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <label>Titre:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">

        <label>Categorie:</label>
        <input type="category" name="category" id="category" value="{{ old('category') }}">

        <label for="content">Contenu:</label>
        <textarea name="content" id="content"> {{ old('content') }} </textarea>

        <button type="submit">Save</button>
    </form>
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li> {{ $error }} </li>
        @endforeach
    </ul>
    @endif
</body>
</html>