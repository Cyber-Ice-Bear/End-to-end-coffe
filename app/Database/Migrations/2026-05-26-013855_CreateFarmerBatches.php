<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFarmerBatches extends Migration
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

            'batch_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'farmer_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'origin' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],

            'harvest_date' => [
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

        $this->forge->createTable('farmer_batches');
    }

    public function down()
    {
        $this->forge->dropTable('farmer_batches');
    }
}