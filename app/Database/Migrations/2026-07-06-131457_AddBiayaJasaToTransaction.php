<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBiayaJasaToTransaction extends Migration
{
    public function up()
    {
        $fields = [
            'biaya_jasa' => [
                'type' => 'DOUBLE',
                'null' => true,
            ]
        ];

        $this->forge->addColumn('transaction', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', 'biaya_jasa');
    }
}
