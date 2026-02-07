<h1>Universes</h1>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>id</th>
        <th>universe</th>
        <th>company</th>
        <th>age</th>
    </tr>

    @foreach($universes as $u)
    <tr>
        <td>{{ $u->id }}</td>
        <td>{{ $u->universe }}</td>
        <td>{{ $u->company }}</td>
        <td>{{ $u->age }}</td>
    </tr>
    @endforeach
</table>
