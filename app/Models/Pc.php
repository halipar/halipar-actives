<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pc extends Model
{
    use HasFactory;

    protected $table = 'pcs';

    protected $fillable = [
        'admin_server',
        'user_id',
        'group_id',
        'group',
        'device_name',
        'inventory_status',
        'motherboard',
        'cpu',
        'memory_mb',
        'storage_details',
        'total_gb',
        'available_gb',
        'video_adapter',
        'network_controller',
        'sound_card',
        'optical_drive',
        'monitor',
        'ip_address',
        
    ];

    public function user(){
        return $this->belongsTo(KscUser::class, 'user_id');
    }

    public function group(){
        return $this->belongsTo(Group::class);
    }


    
}