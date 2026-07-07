<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVoucherAndFreeMouseToTransaction extends Migration
{
    public function up()
    {
        $fields = [
            'voucher_code' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'diskon_voucher' => [
                'type' => 'DOUBLE',
                'null' => true,
            ],
            'free_mouse' => [
                'type' => 'DOUBLE',
                'null' => true,
            ]
        ];

        $this->forge->addColumn('transaction', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', 'voucher_code');
        $this->forge->dropColumn('transaction', 'diskon_voucher');
        $this->forge->dropColumn('transaction', 'free_mouse');
    }
}