@extends('./actives/master')
@section('content')
    <div class="sys-container">
        <div class="sys-title">
            <h2 class="title">SysCatalogue</h2>
        </div>
        

        {{-- TABLE --}}
        <div class="table-filter">
            <form action="{{ route('type_active.index') }}">

                <label for="id">ID</label>
                <select name="id" id="">
                    @foreach ($tas as $ta)
                        <option value="{{$ta->id}}">{{$ta->id}}</option>
                    @endforeach

                </select>

                <label for="type">Tipo</label>
                <select name="type" id="">
                    @foreach ($tas->unique('name') as $ta)
                        <option value="{{$ta->name}}">{{$ta->name}}</option>
                    @endforeach
                </select>

                <label for="categor">Categoria</label>
                <select name="category" id="">
                    @foreach ($tas->unique('category_id') as $ta)
                        <option value="{{$ta->category}}">{{$ta->category->name}}</option>
                    @endforeach
                </select>
                <button type="submit">Filtrar</button>
                <button>Limpar Filtros</button>
            </form>
            <button type="button" class="btn btn-secondary"><a href="{{ route('type_active.create') }}">Criar Categoria</a></button>
        </div>

        <div class="list-container">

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

            </div>
        </div>

        {{-- END TABLE --}}

    </div>    
    @endsection 
