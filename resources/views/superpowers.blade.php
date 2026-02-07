<h1>Superpowers</h1>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>id</th>
        <th>name</th>
        <th>description</th>
    </tr>

    @foreach($superpowers as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->description }}</td>
    </tr>
    @endforeach
</table>
