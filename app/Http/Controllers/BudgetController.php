<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Operation;
use Illuminate\Http\Request;
use App\Exports\OperationsExport;
use Maatwebsite\Excel\Facades\Excel;

class BudgetController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->all();
        array_sum($data);
        $budget = Budget::create(['month' => $data['month'], 'total' => $data['total']]);

        foreach ($data['operations'] as $opr) {
            if( $opr['amount'] == '' || $opr['amount'] === 0 || $opr['amount'] === '0') continue;
            $operation = new Operation($opr);
            $operation->budget_id = $budget->id;
            $operation->save();
        }
        return response()->json(['request' => $request->all(), 'budget' => $budget], 200);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $budgets = Budget::all();
        return response()->json(['budgets' => $budgets]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function show(Budget $budget)
    {
        $operations = [];
        foreach ($budget->operations as $opr) {
            $operations[] = array(
                'id' => $opr->id,
                'amount' => $opr->amount,
                'description' => $opr->payment->name,
                'type' => $opr->payment->type,
                'sucursal' => $opr->sucursal->name
            );
        }
        return response()->json(['operations' => $operations]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function edit(Budget $budget)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Budget $budget)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Budget  $budget
     * @return \Illuminate\Http\Response
     */
    public function destroy(Budget $budget)
    {
        $budget->delete();
    }

    public function export(Budget $budget)
    {
        // $data = $request->all();
        return Excel::download(
            new OperationsExport(
                $budget->id
            ), 'presupuesto-'.$budget->month.'.xlsx');
    }
}
