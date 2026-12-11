<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'slug']);
        });

        // Move the existing roles from users.role into the new table
        $now = now();

        $rows = DB::table('users')->select('id', 'role')->get()->map(fn ($user) => [
            'user_id' => $user->id,
            'name' => ucfirst($user->role),
            'slug' => $user->role,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        if ($rows) {
            DB::table('user_roles')->insert($rows);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher', 'student'])->default('student');
        });

        DB::table('user_roles')->where('is_active', true)->orderBy('id')->get()->each(function ($row) {
            DB::table('users')->where('id', $row->user_id)->update(['role' => $row->slug]);
        });

        Schema::dropIfExists('user_roles');
    }
};