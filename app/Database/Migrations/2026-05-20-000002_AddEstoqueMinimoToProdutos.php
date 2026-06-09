<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEstoqueMinimoToProdutos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('produtos', [
            'estoque_minimo' => [
                'type'       => 'int',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'estoque',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produtos', 'estoque_minimo');
    }
}
