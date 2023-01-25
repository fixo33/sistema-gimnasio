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
        Schema::table('payment_records', function (Blueprint $table) {
            // change column to null
            $table->unsignedBigInteger('payment_list_id')->nullable()->change();
            $table->unsignedBigInteger('sucursal_id')->nullable()->change();

            // drop foreign keys
            $table->dropForeign(['payment_list_id']);
            $table->dropForeign(['sucursal_id']);

            // change column cascade
            $table->foreign('payment_list_id')->references('id')->on('payments')->nullOnDelete();
            $table->foreign('sucursal_id')->references('id')->on('sucursal')->nullOnDelete();

            // add new columns
            $table->string('payment_type')->nullable();
            $table->string('payment_name')->nullable();
            $table->string('sucursal_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_records', function (Blueprint $table) {
            //
        });
    }
};
