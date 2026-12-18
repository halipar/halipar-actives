<table class="table list-table table-striped table-light">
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
        @foreach ($pcs as $pc)
            <tr>
                <th scope="row">{{ $pc->user?->name }}</th>
                <td>{{ $pc->group }}</td>
                <td>{{ $pc->total_gb }}GB</td>
                <td>{{ $pc->available_gb }}</td>

                <td><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target=".sys-modal"
                        data-admin-server="{{ $pc->admin_server }}" data-group="{{ $pc->group }}"
                        data-device-name="{{ $pc->device_name }}" data-inventory-status="{{ $pc->inventory_status }}"
                        data-motherboard="{{ $pc->motherboard }}" data-cpu="{{ $pc->cpu }}"
                        data-memory-mb="{{ $pc->memory_mb }}" data-storage-details="{{ $pc->storage_details }}"
                        data-total-gb="{{ $pc->total_gb }}" data-available-gb="{{ $pc->available_gb }}"
                        data-video-adapter="{{ $pc->video_adapter }}"
                        data-network-controller="{{ $pc->network_controller }}"
                        data-sound-card="{{ $pc->sound_card }}" data-optical-drive="{{ $pc->optical_drive }}"
                        data-monitor="{{ $pc->monitor }}" data-ip-address="{{ $pc->ip_address }}"
                        data-ipv6-address="{{ $pc->ipv6_address }}">
                        Mostrar mais
                    </button></td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination-container">
    {{ $pcs->links() }}
</div>
