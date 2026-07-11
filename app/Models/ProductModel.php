<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = \App\Entities\Product::class;
    protected $useSoftDeletes   = false;
    

    protected $allowedFields = ['name', 'slug', 'description', 'price', 'stock', 'status'];

    protected $beforeInsert = ['generateSlug'];
    protected $beforeUpdate = ['generateSlug'];

    protected function generateSlug(array $data): array
    {
        if (isset($data['data']['name'])) {
            $data['data']['slug'] = url_title($data['data']['name'], '-', true);
        }

        return $data;
    }


    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[255]',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Ürün adı boş bırakılamaz.',
            'min_length' => 'Ürün adı en az {param} karakter olmalıdır.',
            'max_length' => 'Ürün adı en fazla {param} karakter olabilir.',

        ],
        'price' => [
            'required' => 'Fiyat alanı zorunludur.',
            'integer' => 'Fiyat tam sayı olmalıdır.',
        ],

        'stock' => [
        'required' => 'Stok alanı zorunludur.',
        'integer'  => 'Stok tam sayı olmalıdır.',
    ],
    ];

    
}
