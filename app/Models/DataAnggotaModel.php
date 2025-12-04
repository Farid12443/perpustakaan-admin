<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataAnggotaModel extends Model
{
    protected $table = 'tb_anggota';

    public function laporan()
    {
        return $this->hasMany(ReportsModel::class, 'anggota_id');
    }

    public function reports()
    {
        return $this->hasMany(ReportsModel::class, 'anggota_id');
    }

    protected $primaryKey = 'id';

    protected $guarded = ['id'];
}
