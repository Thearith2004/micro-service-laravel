<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_role', function (Blueprint $table) {
            // ធានា InnoDB
            $table->engine = 'InnoDB';

            // UUID foreign keys
            $table->uuid('user_id');
            $table->uuid('role_id');

            // Composite primary key (ការពារ duplicate pair)
            $table->primary(['user_id', 'role_id']);

            // Timestamps (បើមិនចាំបាច់ អាចលុបបាន)
            $table->timestamps();

            // Foreign key constraints + cascade on delete
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->cascadeOnDelete();

            $table->foreign('role_id')
                  ->references('id')->on('roles')
                  ->cascadeOnDelete();

            // ជួយ performance ពេល join/filter
            $table->index('user_id');
            $table->index('role_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_role');
    }
};
