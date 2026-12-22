@extends('./actives/master')
@section('content')
    <div class="list-view-container">
        <div class="list-container">
            {{-- FILTER --}}
            <div class="list-filter">
                <div class="btns-container">
                    <h3 class="filter-title">
                        Criação
                    </h3>
                    <div class="btns">
                        <button class="btn btn-list">Atualizar Iventário</button>

                    </div>

                </div>
                <form class="filter-form list-filter-form" action="{{ route('type_active.index') }}">
                    <h3 class="filter-title">
                        Filtragem
                    </h3>

                    <div class="form-group-container">
                        <div class="form-group">
                            <label for="type-active-name" class="filter-label-list">Nome de usúario</label>
                            <input type="text" class="input-filter-list" name="type-active-name"
                                placeholder="Digite aqui...">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1" class="filter-label-list">Grupo</label>
                            <select class="form-control select-filter" id="exampleFormControlSelect1"
                                name="type-active-category">
                                <option value="" selected>Selecione o grupo</option>
                                @foreach ($pcSelect->unique('group') as $pc)
                                    @if ($pc->group)
                                        <option value="{{ $pc->group_id }}">
                                            {{ $pc->group }}
                                        </option>
                                    @endif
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
            {{-- END FILTER --}}

            <div class="list">
                @include('sys-catalogue._partials._partials_sys_table')
            </div>



        </div>

        {{-- MODAL --}}

        <div class="modal fade sys-modal" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">sair</button>

                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered table-striped sys-table">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">IP da Máquina:</th>
                                    <td id="modal-ip"></td>
                                </tr>
                                <tr>
                                    <th>Endereço IPv6:</th>
                                    <td id="modal-ipv6"></td>
                                </tr>
                                <tr>
                                    <th>Nome do Dispositivo:</th>
                                    <td id="modal-device-name"></td>
                                </tr>
                                <tr>
                                    <th>Grupo:</th>
                                    <td id="modal-group"></td>
                                </tr>
                                <tr>
                                    <th>Servidor Admin:</th>
                                    <td id="modal-admin-server"></td>
                                </tr>
                                <tr>
                                    <th>Status de Inventário:</th>
                                    <td id="modal-inventory-status"></td>
                                </tr>
                                <tr>
                                    <th>Processador (CPU):</th>
                                    <td id="modal-cpu"></td>
                                </tr>
                                <tr>
                                    <th>Placa-Mãe:</th>
                                    <td id="modal-motherboard"></td>
                                </tr>
                                <tr>
                                    <th>Memória Total (MB):</th>
                                    <td id="modal-memory-mb"></td>
                                </tr>
                                <tr>
                                    <th>Armazenamento (GB):</th>
                                    <td id="modal-total-gb"></td>
                                </tr>
                                <tr>
                                    <th>Detalhes de Armazenamento:</th>
                                    <td id="modal-storage-details"></td>
                                </tr>
                                <tr>
                                    <th>Adaptador de Vídeo:</th>
                                    <td id="modal-video-adapter"></td>
                                </tr>
                                <tr>
                                    <th>Controlador de Rede:</th>
                                    <td id="modal-network-controller"></td>
                                </tr>
                                <tr>
                                    <th>Placa de Som:</th>
                                    <td id="modal-sound-card"></td>
                                </tr>
                                <tr>
                                    <th>Drive Óptico:</th>
                                    <td id="modal-optical-drive"></td>
                                </tr>
                                <tr>
                                    <th>Monitor:</th>
                                    <td id="modal-monitor"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                    <div class="modal-footer">


                    </div>
                </div>
            </div>
        </div>

        {{-- END MODAL --}}
    </div>
@endsection
