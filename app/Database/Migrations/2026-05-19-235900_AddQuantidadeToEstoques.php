<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQuantidadeToEstoques extends Migration
{
    public function up()
    {
        $this->forge->addColumn('estoques', [
            'quantidade' => ['type' => 'int', 'constraint' => 11, 'null' => false, 'after' => 'id_pruduto']
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('estoques', 'quantidade');
    }
}
