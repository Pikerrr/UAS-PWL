<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToTables extends Migration
{
    public function up()
    {
        $fields = [
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'updated_at'
            ]
        ];

        $tables = [
            'user',
            'product',
            'transaction',
            'transaction_detail'
        ];

        foreach ($tables as $table) {
            if (!$this->db->fieldExists('deleted_at', $table)) {
                $this->forge->addColumn($table, $fields);
            }
        }
    }

    public function down()
    {
        $tables = [
            'user',
            'product',
            'transaction',
            'transaction_detail'
        ];

        foreach ($tables as $table) {
            if ($this->db->fieldExists('deleted_at', $table)) {
                $this->forge->dropColumn($table, 'deleted_at');
            }
        }
    }
}