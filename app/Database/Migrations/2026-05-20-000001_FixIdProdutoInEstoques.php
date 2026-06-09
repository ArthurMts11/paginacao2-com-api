<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixIdProdutoInEstoques extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('estoques', [
            'id_pruduto' => [
                'name'       => 'id_produto',
                'type'       => 'int',
                'constraint' => 11,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('estoques', [
            'id_produto' => [
                'name'       => 'id_pruduto',
                'type'       => 'int',
                'constraint' => 11,
            ]
        ]);
    }
}
