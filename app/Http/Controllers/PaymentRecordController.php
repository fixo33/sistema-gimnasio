<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentRecord;
use App\Models\Sucursal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $paymentRecords = PaymentRecord::select('payment_records.*');
        if ($request->notice) {
            // day == diaActual || (day > ultimoDiaMes && diaActual == ultimoDiaMes)
            $currentDay = Carbon::now()->setTimezone(config('app.timezone'))->format('d');
            $daysMonth = date('t');

            $paymentRecords = $paymentRecords
                ->where('day', $currentDay)
                ->orWhere(function($query) use ($daysMonth, $currentDay) {
                    $query->where('day', '>', $daysMonth)
                          ->whereRaw('? = ?', [$currentDay, $daysMonth]);
                });
        }
        $date = Carbon::now()->setTimezone(config('app.timezone'))->format('d');

        return response()->json(['data' => $paymentRecords->get(), 'date' => $date],200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->merge([
            'payment_type' => Payment::findOrFail($request->payment_list_id)->type,
            'payment_name' => Payment::findOrFail($request->payment_list_id)->name,
            'sucursal_name' => Sucursal::findOrFail($request->sucursal_id)->name,
        ]);
        $paymentRecord = new PaymentRecord($request->all());
        $paymentRecord->save();

        return response()->json(['data' => $paymentRecord]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PaymentRecord  $paymentRecord
     * @return \Illuminate\Http\Response
     */
    public function show(PaymentRecord $paymentRecord)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PaymentRecord  $paymentRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(PaymentRecord $paymentRecord)
    {
        return response()->json(['data' => $paymentRecord]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PaymentRecord  $paymentRecord
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PaymentRecord $paymentRecord)
    {
        $request->merge([
            'payment_type' => Payment::findOrFail($request->payment_list_id)->type,
            'payment_name' => Payment::findOrFail($request->payment_list_id)->name,
            'sucursal_name' => Sucursal::findOrFail($request->sucursal_id)->name,
        ]);
        $paymentRecord->update($request->all());
        return response()->json(['data' => $paymentRecord]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PaymentRecord  $paymentRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentRecord $paymentRecord)
    {
        $paymentRecord->delete();
    }
}
