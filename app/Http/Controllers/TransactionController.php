<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\TransactionsExport;
use App\Models\Sucursal;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function export(Request $request)
    {
        $data = $request->all();
        $sucursal_ids = explode(',', $data['sucursales']);
        $sucursales = collect([]);
        foreach ($sucursal_ids as $id) {
            $sucursales->push(Sucursal::find($id)->name);
        }
        return Excel::download(
            new TransactionsExport(
                $data['fecha_inicial'],
                $data['fecha_final'],
                $sucursales
            ), 'reporte-'.$data['fecha_inicial'].'-a-'.$data['fecha_final'].'.xlsx');
    }

    public function index(Request $request)
    {
        $transactions = Transaction::whereType('egreso')
        ->select('transactions.*');

        if ($request->fecha_inicial || $request->fecha_final) {
            $sucursales_id = explode(',', $request->sucursales);
            $expenses = $request->egresos != '' ? explode(',', $request->egresos) : [];

            $sucursales = collect([]);
            foreach ($sucursales_id as $id) {
                $sucursales->push(Sucursal::find($id)->name);
            }
            $transactions = $transactions
            ->whereBetween('admission_date',[$request->fecha_inicial , $request->fecha_final])
            ->where(function($query) use ($sucursales) {
                foreach ($sucursales as $idSuc) {
                    $query = $query->orWhere('sucursal_name', $idSuc);
                }
            })
            ->where(function($query) use ($expenses) {
                if (count($expenses) > 0) {
                    foreach ($expenses as $expense) {
                        $query = $query->orWhere('transaction_description', $expense);
                    }
                }
            });
        } else {
            $transactions = $transactions->limit(10);
        }
        $transactions = $transactions->orderBy('id', 'desc')->get();


        return response()->json([
            'transactions' => $transactions
        ]);
    }

    public function handleFiles(Request $request)
    {
        $transaction = Transaction::find($request->tr_id);
        $status = false;
        $link = null;

        switch ($request->action) {
            case 'add':
                if ($request->file('file')) {
                    if ($transaction->file) Storage::disk('public')->delete('files/' . $transaction->file);
                    $file = $request->file('file');
                    $extension = $file->getClientOriginalExtension();
                    $fileName = md5(time()) . '.' . $extension; // a unique file name

                    $disk = Storage::disk('public');
                    $disk->putFileAs('files', $file, $fileName);
                    $transaction->file = $fileName;

                    $transaction->save();
                    $status = true;
                }
                break;
            case 'view':
                $link = asset("storage/$transaction->file");
                $status = true;
                break;
            case 'delete':
                if ($transaction->file)
                    Storage::disk('public')->delete('files/' . $transaction->file);
                $transaction->file = null;
                $transaction->save();
                $status = true;
                break;

            default:
                # code...
                break;
        }

        return response()->json([
            'status' => $status,
            'data' => $link,
        ]);
    }
}
