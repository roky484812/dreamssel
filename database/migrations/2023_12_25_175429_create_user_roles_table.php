<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->string('role', 15);
        });

        $roles = [
            [
                'id' => '1',
                'role' => 'admin'
            ], [
                'id' => '2',
                'role' => 'editor'
            ], [
                'id' => '3',
                'role' => 'distributor'
            ]
        ];

        DB::table('user_roles')->insert($roles);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_roles');
    }
};
