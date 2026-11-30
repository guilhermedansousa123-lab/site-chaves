<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // A tabela admins já é criada pela migration create_admins_table.
    }

    public function down(): void
    {
        // A tabela admins pertence à migration create_admins_table.
    }
};
