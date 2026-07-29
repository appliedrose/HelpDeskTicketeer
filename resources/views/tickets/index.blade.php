<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2> All Tickets: </h2>
    <a href="{{ route('tickets.create') }}">Créer un nouveau tiquet?</a>
    @foreach ($tickets as $ticket)
        <h3> {{ $ticket->title   }} </h3>
        <h4> status: {{ $ticket->status }} </h4>
        <h4> category: {{ $ticket->category }} </h4>
        <p>  {{ $ticket->content }} </p>

    @endforeach


</body>
</html>