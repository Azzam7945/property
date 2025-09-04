<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('address');
            $table->foreignId('cities_id')->constrained();
            $table->foreignId('area_id')->constrained();
            $table->foreignId('category_id')->constrained('property_categories');
            $table->integer('size');
            $table->integer('views_count');
            $table->integer('type');
            $table->integer('num_bedrooms');
            $table->integer('num_bathrooms');
            $table->text('description');
            $table->integer('price');
            $table->foreignId('status_id')->constrained();
            $table->text('cause_reject')->nullable();
            $table->decimal('latitude', 24, 16)->nullable(); //  خط العرض
            $table->decimal('longitude', 24, 16)->nullable(); //  خط الطول
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('properties');
    }
};
