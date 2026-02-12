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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_roles_id')->comment('Fill with id from table user_roles');
            $table->string('nis', 100)
                    ->comment('Fill with nis of user (Only For Student Role)')
                    ->nullable();
            $table->string('name', 100)
                ->comment('Fill with name of user');
            $table->string('email', 50)
                ->comment('Fill with user email for login');
            $table->string('password', 255)
                ->comment('Fill with user password');
            $table->string('photo', 100)
                ->comment('Fill with user profile picture')
                ->nullable();
            $table->timestamp('updated_security')
                ->comment('Fill with timestamp when user update password / email')
                ->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->uuid('created_by')->comment('Fill with user_id in table user')->nullable();;
            $table->uuid('updated_by')->comment('Fill with user_id in table user')->nullable();;
            $table->uuid('deleted_by')->comment('Fill with user_id in table user')->nullable();;

            $table->index('user_roles_id');
            $table->index('email');
            $table->index('name');
            $table->index('updated_security');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
