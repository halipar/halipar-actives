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
        Schema::create('ksc_users', function (Blueprint $table) {
            $table->id();
            $table->string('admin_server')->nullable();
            $table->foreignId('group_id')->constrained();
            $table->string('group')->nullable();
            $table->string('dns_domain')->nullable();
            $table->string('dns_name')->nullable();
            $table->string('device')->nullable();
            $table->string('status')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('dept')->nullable();
            $table->string('brand')->nullable();
            $table->string('manager')->nullable();
            $table->string('phone')->nullable();
            $table->string('cellphone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ksc_users');
    }
};
