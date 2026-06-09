<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenomearLanchesParaProdutos extends Migration
{
    public function up()
    {
        $this->forge->renameTable('lanches', 'produtos');
    }

    public function down()
    {
        $this->forge->renameTable('produtos', 'lanches');
    }
}
