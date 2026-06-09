<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoriaToProducts extends Migration
{
    public function up()
    {
         $this->forge->addColumn('produtos', [
        'categoria' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
            'null'       => true,
            'after'      => 'nome',
        ],
    ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produtos', 'categoria');
    }
}
