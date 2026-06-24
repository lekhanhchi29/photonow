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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('photographer_id');
            $table->integer('category_id');
            $table->date('booking_date');
            // 1: Ngoai troi 2: Studio
            $table->integer('context');
            $table->integer('location_id');
            $table->string('detail_location');
            $table->string('title');
            $table->string('note')->nullable();
            // 1:Cho xac nhan 2:Cho dat coc 3:Da xac nhan 4:Dang dien ra 
            // 5:Cho giao anh 6:Hoan thanh 7:Khach huy 8:Tho huy
            $table->integer('status')->default(1);
            $table->float('total_price');
            $table->integer('participants');
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
