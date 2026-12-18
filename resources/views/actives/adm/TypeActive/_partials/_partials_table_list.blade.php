
<table class="table list-table table-striped table-light">
    <thead>
        <tr>
            <th scope="col">ID:</th>
            <th scope="col">Tipo</th>
            <th scope="col">Categoria</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($tas as $ta)
            <tr>
                <th scope="row">{{ $ta->id }}</th>
                <td>{{ $ta->name }}</td>
                <td>{{ $ta->category->name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination-container">
    {{ $tas->links() }}
</div>