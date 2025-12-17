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
        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('branch_id');
            $table->uuid('category_id');
            $table->string('patient_number')->unique();
            $table->string('name');
            $table->integer('age')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('phone');
            $table->string('address')->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('branch_id')
            ->references('id')
            ->on('branches')
            ->onDelete('cascade');

            $table->foreign('category_id')
            ->references('id')
            ->on('patient_categories')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('patients');
    }
};
