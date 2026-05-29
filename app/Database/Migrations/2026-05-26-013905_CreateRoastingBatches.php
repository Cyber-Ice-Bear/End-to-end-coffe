<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoastingBatches extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'farmer_batch_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],

            'batch_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'roast_level' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'production_date' => [
                'type' => 'DATE',
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'farmer_batch_id',
            'farmer_batches',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('roasting_batches');
    }

    public function down()
    {
        $this->forge->dropTable('roasting_batches');
    }
}