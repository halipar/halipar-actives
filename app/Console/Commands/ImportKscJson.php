<?php

namespace App\Console\Commands;

use App\Models\Group;
use App\Models\Pc;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('app:import-ksc-json')]
#[Description('Command description')]
class ImportKscJson extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pcs_ksc_json = base_path('kaspersky/xmlFiles/pcs_ksc.json'); // pega o arquivo json do ksc

        $ksc_data = json_decode(File::get($pcs_ksc_json), true);
        
        // transforma o json em lista



        foreach ($ksc_data as $pc){ 
            $group = Group::firstOrCreate([
                    'name' => $pc['grupo'],
                ]);

            Pc::updateOrCreate(
                [
                    'device_name' => $pc['device_name'],
                ],
                [
                'admin_server' => $pc['admin_server'],
                'group_id' => $group->id,
                'group' => $pc['grupo'],
                'motherboard' => $pc['motherboard'],
                'cpu' => $pc['cpu'],
                'memory_mb' => $pc['memory_mb'],
                'storage_details' => $pc['storage_details'],
                'total_gb' => $pc['total_gb'],
                'available_gb' => $pc['available_gb'],
                'video_adapter' => $pc['video_adapter'],
                'network_controller' => $pc['network_controller'],
                'sound_card' => $pc['sound_card'],
                'optical_drive' => $pc['optical_drive'],
                'monitor' => $pc['monitor'],
                'ip_address' => $pc['ip_address'],
            
            ]);
        }

        
    }
}
