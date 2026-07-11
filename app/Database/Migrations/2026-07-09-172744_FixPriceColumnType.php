<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixPriceColumnType extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('products', [
            'price' => [
                'name'       => 'price',
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('products', [
            'price' => [
                'name'       => 'price',
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
        ]);
    }
}