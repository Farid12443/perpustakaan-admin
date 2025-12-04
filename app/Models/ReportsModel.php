<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportsModel extends Model
{
    public $timestamps = false;

    // inisialisasi tabel products
    protected $table = 'tb_reports';

    public function tb_anggota()
    {
        return $this->belongsTo(DataAnggotaModel::class, 'anggota_id', 'id');
    }

    public function bukus()
    {
        return $this->belongsToMany(
            DataBukuModel::class,
            'tb_reportbuku',   // nama tabel pivot
            'report_id',       // FK dari pivot ke reports
            'buku_id'          // FK dari pivot ke buku
        )->withPivot('jumlah');
    }

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    public function buku()
    {
        return $this->belongsToMany(DataBukuModel::class, 'tb_reportbuku', 'report_id', 'buku_id')
            ->withPivot('jumlah')
            ->withTimestamps();
    }
}
