<?php

namespace App\Models;

use CodeIgniter\Model;

class MBiodata extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_lengkap', 'tempat_lahir','tanggal_lahir', 'jenis_kelamin', 'alamat', 'no_hp', 'pekerjaan'];
}
