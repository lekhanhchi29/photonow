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
        Schema::create('photographers', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('bio')->nullable();
            $table->integer('exp_years');
            $table->integer('location_id');
            $table->float('rating')->nullable();
            $table->integer('rating_id')->nullable();
            $table->string('devices');
            $table->string('address')->nullable();
            // 1:Nam 2:Nu
            $table->integer('gender')->nullable();
            $table->string('link_profile')->nullable();
            $table->string('cccd_front')->nullable();
            $table->string('cccd_back')->nullable();
            // 1:Ca nhan 2:Ekip
            $table->integer('woking_model')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('tax_code')->nullable();
            // 1:Cho duyet 2:Da duyet 3:Tam nghi 4:Bi tu choi
            $table->integer('status')->default(1);
            $table->integer('likes')->nullable();
            $table->float('balance')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photographers');
    }
};
