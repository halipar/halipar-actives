<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KscUser extends Model
{
    use HasFactory;

    protected $table = 'ksc_users';

    protected $fillable = [
        "admin_server",
        'group_id',
        "group",
        "dns_name",
        "dns_domain",
        "device",
        "status",
        "name",
        "email",
        "dept",
        "brand",
        "manager",
        "phone",
        "cellphone",

    ];

    public function pcs()
    {
        return $this->hasMany(Pc::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
