@extends('actives/master')


@section('content')

<div class="list-view-container">

        {{-- TABLE --}}


        <div class="list-container">

            <div class="list-filter">
                <div class="btns-container">
                    <h3 class="filter-title">
                        Criação
                    </h3>
                    <div class="btns">
                        <a href="{{{ route('actives.create') }}}"><button class="btn btn-list">Criar Ativo</button></a>
                        <a href="{{ route('type_active.create') }}"><button class="btn btn-list">Criar tipo de ativo</button></a>
                        <a href="{{ route('categories.create') }}"><button class="btn btn-list">Criar categoria</button></a>
                        
                    </div>

                </div>
                <form class="filter-form list-filter-form" action="{{ route('type_active.index') }}">
                    <h3 class="filter-title">
                        Filtragem
                    </h3>

                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="type-active-name" class="filter-label-list">Tipo</label>
                            <input type="text" class="input-filter-list" name="type-active-name"
                                placeholder="Digite aqui...">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1" class="filter-label-list">Categoria</label>
                            <select class="form-control select-filter" id="exampleFormControlSelect1"
                                name="type-active-category">
                                <option value="" selected>Selecione a categoria</option>
                                @foreach ($actives->unique('category_id') as $active)
                                    <option value="{{ $active->category_id }}">{{ $active->category?->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-btn-container">
                        <button type="submit" class="btn  btn-list">Filtrar</button>
                        <a href="{{ route('type_active.index') }}"><button class="btn btn-list">Limpar Filtros</button></a>
                    </div>



                </form>



            </div>

            <div class="list">

                @include('actives._activesPartials._actives_table_list')

            </div>
        </div>


        {{-- END TABLE --}}

    </div>

@endsection


