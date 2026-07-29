<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk | Create a Ticket</title>
</head>
<body>
    <h1>Créer un tiquet</h1>
    <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Titre:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        
        <label>Categorie:</label>
        <select name="category">
            @foreach ($categories as $category)
                <option value="{{ $category->name }}">{{ $category->label }}</option>
            @endforeach
        </select>

        <label for="content">Contenu:</label>
        <textarea name="content" id="content"> {{ old('content') }} </textarea>

        <label>Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">

        <label>Numéro Telephone</label>
        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}">

        <label for="misc">Fichier Supplémentaire:</label>
        <input type="file" name="misc" id="misc">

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