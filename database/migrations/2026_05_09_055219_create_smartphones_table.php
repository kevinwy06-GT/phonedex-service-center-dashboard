<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_smartphones_table.php

    // database/migrations/xxxx_xx_xx_xxxxxx_create_smartphones_table.php

public function up(): void
{
    Schema::create('smartphones', function (Blueprint $table) {
        $table->id();
        $table->string('brand_name');
        $table->string('model');
        $table->integer('price');
        $table->float('rating')->nullable();
        $table->integer('has_5g');
        $table->integer('has_nfc');
        $table->integer('has_ir_blaster');
        $table->string('processor_brand')->nullable();
        $table->integer('num_cores')->nullable();
        $table->float('processor_speed')->nullable(); // GHz
        
        // URUTAN YANG BENAR (Baterai dulu, baru RAM):
        $table->integer('battery_capacity')->nullable(); // mAh
        $table->integer('fast_charging_available')->nullable();
        $table->float('fast_charging')->nullable();      // Watt
        $table->integer('ram_capacity')->nullable();   // GB
        $table->integer('internal_memory')->nullable(); // GB
        
        $table->float('screen_size')->nullable();
        $table->integer('refresh_rate')->nullable();
        $table->string('resolution')->nullable();
        $table->integer('num_rear_cameras')->nullable();
        $table->integer('num_front_cameras')->nullable();
        $table->string('os')->nullable();
        $table->integer('primary_camera_rear')->nullable();
        $table->integer('primary_camera_front')->nullable();
        $table->integer('extended_memory_available')->nullable();
        $table->string('extended_upto')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smartphones');
    }
};
