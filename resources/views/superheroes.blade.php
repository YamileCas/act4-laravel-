<h1>Superheroes</h1>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>id</th>
        <th>name</th>
        <th>real_name</th>
        <th>gender</th>
        <th>id_universe</th>
    </tr>

    @foreach($superheroes as $s)
    <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->real_name }}</td>
        <td>{{ $s->gender }}</td>
        <td>{{ $s->id_universe }}</td>
    </tr>
    @endforeach
</table>
