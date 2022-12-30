<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Operation;
use Illuminate\Http\Request;
use App\Exports\OperationsExport;
use Maatwebsite\Excel\Facades\Excel;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $budgets = Budget::with('operations', 'operations.sucursal', 'operations.payment')->orderBy('id', 'desc')->get();
        return response()->json(['data' => $budgets]);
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
        $data = $request->all();

        $anyOpr = array_filter($data['operations'], function($opr) {
            return ( isset($opr['key']) && strpos($opr['key'], 'Fijo') !== false && ($opr['amount'] == '' || $opr['amount'] === 0 || $opr['amount'] === '0'));
        });

        if( count($anyOpr) > 0 ) {
            return response()->json(['message' => 'No se puede guardar un presupuesto con gastos fijos vacíos o en 0'], 500);
        }

        // array_sum($data);
        $budget = Budget::create(['month' => $data['month'], 'total' => $data['total']]);

        foreach ($data['operations'] as $opr) {
            if( $opr['amount'] == '' || $opr['amount'] === 0 || $opr['amount'] === '0') continue;
            $operation = new Operation($opr);
            $operation->budget_id = $budget->id;
            $operation->save();
        }
        return response()->json(['data' => $budget], 200);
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
        return response()->json(['data' => $operations]);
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
        $data = $request->all();

        $anyOpr = array_filter($data['operations'], function($opr) {
            return ( isset($opr['key']) && strpos($opr['key'], 'Fijo') !== false && ($opr['amount'] == '' || $opr['amount'] === 0 || $opr['amount'] === '0'));
        });

        if( count($anyOpr) > 0 ) {
            return response()->json(['message' => 'No se puede guardar un presupuesto con gastos fijos vacíos o en 0'], 500);
        }

        // array_sum($data);
        $budget->update($data);
        // $budget = Budget::create(['month' => $data['month'], 'total' => $data['total']]);

        foreach ($data['operations'] as $opr) {
            if( $opr['amount'] == '' || $opr['amount'] === 0 || $opr['amount'] === '0') continue;
            if( !isset($opr['id']) ) {
                $operation = new Operation($opr);
                $operation->budget_id = $budget->id;
                $operation->save();
            } else {
                $operation = Operation::find($opr['id']);
                $operation->update($opr);
            }
        }
        return response()->json(['data' => $budget], 200);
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
        return response()->json(['msg', 'deleted']);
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
