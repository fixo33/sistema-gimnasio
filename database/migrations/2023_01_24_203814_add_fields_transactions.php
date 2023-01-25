<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::table('transactions', function (Blueprint $table) {
            // change column to null
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->unsignedBigInteger('sucursal_id')->nullable()->change();
            $table->unsignedBigInteger('boxcut_id')->nullable()->change();

            // drop foreign keys
            $table->dropForeign(['user_id']);
            $table->dropForeign(['sucursal_id']);
            $table->dropForeign(['boxcut_id']);
            $table->dropForeign(['expense_id']);

            // change column cascade
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('sucursal_id')->references('id')->on('sucursal')->nullOnDelete();
            $table->foreign('boxcut_id')->references('id')->on('boxcuts')->nullOnDelete();
            $table->foreign('expense_id')->references('id')->on('expenses')->nullOnDelete();

            // // add new columns
            $table->string('transaction_description')->nullable();
            $table->string('username')->nullable();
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
        Schema::table('transactions', function (Blueprint $table) {
            //
        });
    }
};
