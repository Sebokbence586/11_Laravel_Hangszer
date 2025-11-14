<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instruments', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->primary('id');
            $table->string('name', 191)->nullable();
            $table->text('description')->nullable();
            $table->string('brand', 255)->nullable();
            $table->integer('price')->nullable();
            $table->integer('quantity')->nullable();

            $table->string('personName', 255)->nullable();
            $table->string('zipcode', 10)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->date('dob')->nullable();

            $table->boolean('is_published')->default(false);
            $table->date('start_date')->nullable();
            $table->dateTime('scheduled_posting')->nullable();
            $table->time('delivery_time')->default('09:00:00');
            $table->decimal('final_price', 10, 2)->default(0.00);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instruments');
    }
};
