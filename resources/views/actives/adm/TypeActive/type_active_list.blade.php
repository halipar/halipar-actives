@extends('./actives/master')
@section('content')
    <div class="list-view-container">

        {{-- TABLE --}}


        <div class="list-container">

            <div class="list-filter">
                <form class="filter-form list-filter-form" action="{{ route('type_active.index') }}">

                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Tipo</label>
                            <select class="form-control select-filter" id="exampleFormControlSelect1">
                                <option value="" selected>Selecione o tipo de ativo</option>
                                @foreach ($tasSelect->unique('name') as $ta)
                                    <option value="{{ $ta->name }}">{{ $ta->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Tipo</label>
                            <select class="form-control select-filter" id="exampleFormControlSelect1">
                                <option value="" selected>Selecione a categoria</option>
                                @foreach ($tasSelect->unique('category_id') as $ta)
                                    <option value="{{ $ta->category_id }}">{{ $ta->category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-btn-container">
                        <button type="submit" class="btn btn-success">Filtrar</button>
                        <button class="btn btn-danger">Limpar Filtros</button>
                        <a href="{{ route('type_active.create') }}"><button type="button" class="btn btn-secondary">Criar
                                Categoria</button></a>
                    </div>



                </form>



            </div>

            <div class="list">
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
                <!-- Button trigger modal -->

                {{-- Pagination --}}
                <div class="pagination-container">
                    {{ $tas->links() }}
                </div>


            </div>
        </div>


        {{-- END TABLE --}}

    </div>
@endsection
