<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SetNewStructure extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:new-structure';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setear la nueva estructura de la base de datos';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // run migrations
        $this->call('migrate');

        // show message
        $this->info('Actualizando la tabla transactions...');
        DB::table('transactions')->update([
            'transaction_description' => DB::raw('IF(type = "ingreso", income_description, (SELECT name FROM expenses WHERE id = transactions.expense_id))'),
            'username' => DB::raw('(SELECT name FROM users WHERE id = transactions.user_id)'),
            'sucursal_name' => DB::raw('(SELECT name FROM sucursal WHERE id = transactions.sucursal_id)'),
        ]);

        // show message
        $this->info('Actualizando la tabla operations...');
        DB::table('operations')->update([
            'sucursal_name' => DB::raw('(SELECT name FROM sucursal WHERE id = operations.sucursal_id)'),
            'payment_type' => DB::raw('(SELECT type FROM payments WHERE id = operations.payment_id)'),
            'payment_name' => DB::raw('(SELECT name FROM payments WHERE id = operations.payment_id)'),
        ]);

        $this->info('Actualizando la tabla payment_records...');
        DB::table('payment_records')->update([
            'payment_type' => DB::raw('(SELECT type FROM payments WHERE id = payment_records.payment_list_id)'),
            'payment_name' => DB::raw('(SELECT name FROM payments WHERE id = payment_records.payment_list_id)'),
            'sucursal_name' => DB::raw('(SELECT name FROM sucursal WHERE id = payment_records.sucursal_id)'),
        ]);

        // show message
        $this->info('Finalizado!');
    }
}
