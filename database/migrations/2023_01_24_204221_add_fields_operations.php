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
        Schema::table('operations', function (Blueprint $table) {
            // change column to null
            // DB::query("ALTER TABLE `operations` CHANGE `sucursal_id` `sucursal_id` BIGINT(20) UNSIGNED NULL;");
            $table->unsignedBigInteger('sucursal_id')->nullable()->change();
            $table->unsignedBigInteger('payment_id')->nullable()->change();
            $table->unsignedBigInteger('budget_id')->nullable()->change();

            // drop foreign keys
            $table->dropForeign(['sucursal_id']);
            $table->dropForeign(['payment_id']);
            $table->dropForeign(['budget_id']);

            // change column cascade
            $table->foreign('sucursal_id')->references('id')->on('sucursal')->nullOnDelete();
            $table->foreign('payment_id')->references('id')->on('payments')->nullOnDelete();
            $table->foreign('budget_id')->references('id')->on('budgets')->nullOnDelete();

            // add new columns
            $table->string('sucursal_name')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
