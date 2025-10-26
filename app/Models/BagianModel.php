<?php

namespace App\Models;

use CodeIgniter\Model;

class BagianModel extends Model
{
    protected $table            = 'bagian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object'; // Kita akan pakai object biar gampang
    protected $useTimestamps    = true; // Otomatis isi created_at & updated_at
    protected $allowedFields    = ['nama_bagian']; // Hanya ini yang boleh diisi manual
}