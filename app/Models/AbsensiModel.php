<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
        'nip',
        'jabatan',
        'divisi',
        'keterangan',
        'tanda_tangan'
    ];
}