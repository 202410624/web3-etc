<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddContactFieldsToMessage extends Migration
{
    public function up()
    {
        // Existing messages can predate the contact form and lack sender details.
        $this->forge->addColumn('message', [
            'nom' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'courriel' => ['type' => 'VARCHAR', 'constraint' => 254, 'null' => true],
            'sujet' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('message', ['nom', 'courriel', 'sujet']);
    }
}
