<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('name');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('address');
        });

        // Copy the login email of existing students into the new column
        DB::statement('UPDATE students INNER JOIN users ON users.id = students.user_id SET students.email = users.email');
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['email', 'status']);
        });
    }
};