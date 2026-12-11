<?php

namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $table            = 'aset';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'kode_aset',
        'nama_aset',
        'lokasi',
        'kondisi',
        'keterangan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id' => 'permit_empty|is_natural_no_zero',
        'kode_aset' => [
            'rules'  => 'required|max_length[20]|is_unique[aset.kode_aset,id,{id}]',
            'errors' => [
                'required'    => 'Kode aset wajib diisi.',
                'max_length'  => 'Kode aset maksimal 20 karakter.',
                'is_unique'   => 'Kode aset sudah digunakan.',
            ],
        ],
        'nama_aset' => [
            'rules'  => 'required|max_length[150]',
            'errors' => [
                'required'   => 'Nama aset wajib diisi.',
                'max_length' => 'Nama aset maksimal 150 karakter.',
            ],
        ],
        'lokasi' => [
            'rules'  => 'required|max_length[100]',
            'errors' => [
                'required'   => 'Lokasi wajib diisi.',
                'max_length' => 'Lokasi maksimal 100 karakter.',
            ],
        ],
        'kondisi' => [
            'rules'  => 'required|in_list[Baik,Rusak]',
            'errors' => [
                'required' => 'Kondisi wajib dipilih.',
                'in_list'  => 'Kondisi hanya boleh "Baik" atau "Rusak".',
            ],
        ],
    ];

    protected $validationMessages = [];
}