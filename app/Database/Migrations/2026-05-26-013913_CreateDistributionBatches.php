<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDistributionBatches extends Migration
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

            'roasting_batch_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],

            'batch_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'store_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'distribution_date' => [
                'type' => 'DATE',
            ],

            'qr_code' => [
                'type' => 'TEXT',
                'null' => true,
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
            'roasting_batch_id',
            'roasting_batches',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('distribution_batches');
    }

    public function down()
    {
        $this->forge->dropTable('distribution_batches');
    }
}