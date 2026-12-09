@extends('./actives/master')
@section('content')
    <div class="sys-container">
        <div class="sys-title">
            <h2 class="title">SysCatalogue</h2>
        </div>
        {{-- FILTER --}}

        <form action="{{ route('sys.index') }}" method="GET" class="form-search">

            {{-- GROUP --}}
            <label for="search" class="search">Selecione o grupo:</label>
            <select name="group" class="group-select">
                <option selected >Grupos:</option>
                @foreach ($pcs->unique('group_id') as $group)
                    <option value="{{$group->group_id}}">{{$group->group}}</option>
                @endforeach
            </select>

            {{-- USER NAME --}}
            <select name="group" class="group-select">
                <option selected >Grupos:</option>
                @foreach ($pcs->unique('user') as $group)
                    <option value="{{$group->group_id}}">{{$group->group}}</option>
                @endforeach
            </select>

            
            <button type="submit" class="btn btn-success btn-search">Procurar</button>
        </form>

        {{-- END FILTER --}}

        {{-- TABLE --}}
        <div class="machines">

            <div class="list">
                <table class="table pcs-table table-striped table-light">
                    <thead>
                        <tr>
                            <th scope="col">Usuário:</th>
                            <th scope="col">Grupo</th>
                            <th scope="col">Memória total</th>
                            <th scope="col">Memória disponível</th>
                            <th scope="col"></th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tas as $ta)
                            <tr>
                                <th scope="row">{{ $ta->id }}</th>
                                <td>{{ $ta->name }}</td>
                                <td>{{ $ta->category_id->name }}GB</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <!-- Button trigger modal -->

            </div>
        </div>

        {{-- END TABLE --}}

        
    @endsection
