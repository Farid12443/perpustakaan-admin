<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBukuModel extends Model
{
    protected $table = 'tb_databuku';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    public function reports()
    {
        return $this->belongsToMany(ReportsModel::class, 'tb_reportbuku', 'buku_id', 'report_id')
            ->withPivot('jumlah')
            ->withTimestamps();
    }
}
