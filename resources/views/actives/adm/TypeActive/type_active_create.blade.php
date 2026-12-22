@extends('./actives/master')
@section('content')
    <div class="list-view-container">

        <div class="create-form-container">
            

            

            <form class="create-form create-ta-form" id="create-type-active-form" action="{{ route('type_active.store') }}"
                method="POST">
                @csrf

                <div class="form-group">
                    <label for="type-active-name" class="create-label">Insina o nome do Ativo:</label>
                    <input type="text" class="form-control" id="type-active-name" aria-describedby="emailHelp"
                        placeholder="Exemplo: computador..." name="type-active-name">
                </div>

                <div class="form-group">
                    <label for="type-active-category" class="create-label">Insina a categoria do Ativo:</label>
                    <select class="form-control create-select" id="type-active-category" name="type-active-category">
                        <option value="" selected>Escolha...</option>
                        @foreach ($ctgs as $ctg)
                            <option value="{{ $ctg->id }}">{{ $ctg->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Criar</button>
                <a href="{{ route('type_active.index') }}"><button type="button" class="btn btn-info">Voltar</button></a>
            </form>

            
        </div>
    </div>
@endsection
