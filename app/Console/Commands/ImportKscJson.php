<?php

namespace App\Console\Commands;

use App\Models\Group;
use App\Models\KscUser;
use App\Models\Pc;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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

        $users_ksc_json = base_path('kaspersky/jsonFiles/users_ksc.json');
       // $ksc_hostname = base_path('kaspersky/jsonFiles/hostname.json'); 
        $pcs_ksc_json = base_path('kaspersky/jsonFiles/pcs_ksc.json'); // pega o arquivo json do ksc

        

        $ksc_hw = json_decode(File::get($pcs_ksc_json), true);

        $ksc_user = json_decode(File::get($users_ksc_json), true);
        
       


// LISTA DE HARDWARE
        foreach ($ksc_hw as $pc){ 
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

// LISTA DE USERS

        foreach($ksc_user as $user){
            $group = Group::firstOrCreate([
                    'name' => $user['group'],
                ]);
            
        KscUser::updateOrCreate(
            [
                "admin_server" => $user["admin_server"],
                "group" => $user["group"],
                "group_id" => $group->id,
                "dns_name" => $user["dns_name"],
                "dns_domain" => $user["dns_domain"],
                "device" => $user["device"],
                "status" => $user["status"],
                "name" => $user["name"],
                "email" => $user["email"],
                "dept" => $user["dept"],
                "brand" => $user["brand"],
                "manager" => $user["manager"],
                "phone" => $user["phone"],
                "cellphone" => $user["cellphone"]
            ]
        );

        }

        KscUser::where('device', 'LIKE', '%w%ts%')->delete();
        KscUser::where('name', 'LIKE', '%Admin%')->delete();

        DB::table('pcs')->join('ksc_users', 'pcs.device_name', '=', 'ksc_users.device')
        ->update([
            'pcs.user_id' => DB::raw('ksc_users.id')
        ]);


        
    }
}
