<?php

namespace App\Http\Controllers;

use App\Models\Boxcut;
use App\Models\Expense;
use App\Models\Sucursal;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BoxcutController extends Controller
{
    public function register(Request $request)
    {
        //return response()->json(['request' => $request->all()], 200);
        try {
            $trsIngreso = array_filter($request->transactions, function($tr) {
                return $tr['type'] == 'ingreso' && $tr['amount'] != 0 && $tr['amount'] != '0' && $tr['amount'] != '';
            });

            // check if trsIngreso < 2
            if (count($trsIngreso) < 2) {
                return response()->json(['message' => 'Debe registrar al menos 2 ingresos'], 400);
            }

            $boxcut = Boxcut::create(['registration_date' => $request->registration_date]);
            $reTrs = [];

            foreach ($request->transactions as $tr) {
                $tr['file'] = null;
                if( $tr['amount'] == '' || $tr['amount'] === 0 || $tr['amount'] === '0') continue;
                // transaction_description,username,sucursal_name
                $tr['transaction_description'] = $tr['type'] == 'ingreso' ? $tr['income_description'] : Expense::findOrfail($tr['expense_id'])->name;
                $tr['username'] = auth()->user()->name;
                $tr['sucursal_name'] = Sucursal::findOrfail($tr['sucursal_id'])->name;

                $transaction = new Transaction($tr);
                $transaction->user_id = auth()->user()->id;
                $transaction->boxcut_id = $boxcut->id;
                $transaction->save();

                if ($tr['type'] == 'egreso') {
                    $reTrs[] = $transaction;
                }
            }
        } catch (Exception $e) {
            dd($e);
            return response()->json([$e], 500);
        }

        return response()->json([
            // 'request' => $request->all(),
            'data' => $boxcut,
            'transactions' => $reTrs
        ], 200);
    }

    public function update(Request $request, Boxcut $boxcut)
    {
        //return response()->json(['request' => $request->all()], 200);
        try {
            $boxcut->update($request->all());
            $reTrs = [];

            // Aquí almacenamos los ids de las transacciones que recibimos.
            $transactionIds = collect($request->transactions)->pluck('id')->filter()->toArray();

            // Ahora eliminamos todas las transacciones asociadas con el boxcut que no estén en la lista.
            Transaction::where('boxcut_id', $boxcut->id)->whereNotIn('id', $transactionIds)->delete();


            foreach ($request->transactions as $tr) {
                $tr['sucursal_name'] = $tr['sucursal_id'] != null ? Sucursal::find($tr['sucursal_id'])->name : '';
                if (!isset($tr['transaction_description'])) {
                    $tr['transaction_description'] = $tr['type'] == 'ingreso' ? $tr['income_description'] : (isset($tr['expense_id']) && $tr['expense_id'] != null ? Expense::find($tr['expense_id'])->name : '');
                    // $tr['transaction_description'] = $tr['income_description'];
                }

                if( !isset($tr['id']) ) {
                    $tr['file'] = null;
                    $tr['username'] = auth()->user()->name;
                    $transaction = new Transaction($tr);
                    $transaction->user_id = auth()->user()->id;
                    $transaction->boxcut_id = $boxcut->id;
                    $transaction->save();
                } else {
                    $transaction = Transaction::find($tr['id']);
                    // $tr['file'] = $tr['file'] === null ? null : $transaction->file;
                    if (empty($tr['transaction_description'])) $tr['transaction_description'] = $transaction->transaction_description;
                    if (empty($tr['sucursal_name'])) $tr['sucursal_name'] = $transaction->sucursal_name;
                    $transaction->update($tr);
                }

                if ($tr['type'] == 'egreso') {
                    $reTrs[] = $transaction;
                }
            }
        } catch (Exception $e) {
            dd($e);
            return response()->json([$e], 500);
        }

        return response()->json([
            // 'request' => $request->all(),
            'data' => $boxcut,
            'transactions' => $reTrs
        ], 200);
    }

    public function saveFiles(Request $request) {
        $transaction = Transaction::find($request->tr_id);
        if ($request->file('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $fileName = md5(time()) . '.' . $extension; // a unique file name

            $disk = Storage::disk('public');
            $disk->putFileAs('files', $file, $fileName);
            $transaction->file = $fileName;

            $transaction->save();

            return response()->json([
                'msg' => 'success'
            ], 200);
        } else if ($transaction->file) {
            Storage::disk('public')->delete('files/' . $transaction->file);
            return response()->json([
                'msg' => 'updated'
            ], 200);
        }
        return response()->json([
            'msg' => null
        ], 200);
    }

    public function index(Request $request)
    {
        $boxcuts = Boxcut::
            with('transactions','transactions.sucursal','transactions.expense')
            ->orderBy('id','desc');
        /*->map(function ($cut, $key) {
            return [
                'id' => $cut->id,
                'registration_date' => $cut->registration_date,
                'shift' => count($cut->transactions) > 0 ? $cut->transactions[0]->shift : '',
                'sucursal' => count($cut->transactions) > 0 ? $cut->transactions[0]->sucursal->name : '',
            ];
        })*/;

        if ($request->fecha_inicial || $request->fecha_final) {
            $sucursales_id = explode(',', $request->sucursales);
            $sucursales = collect([]);
            foreach ($sucursales_id as $id) {
                $sucursales->push(Sucursal::find($id)->name);
            }
            // dd($sucursales);
            $boxcuts = $boxcuts
                ->whereBetween('registration_date', [$request->fecha_inicial , $request->fecha_final]);
            if (!empty($request->sucursales)) {
                $boxcuts = $boxcuts
                    ->whereHas('transactions', function($query) use ($sucursales) {
                        $query->where(function($query) use ($sucursales) {
                            foreach ($sucursales as $idSuc) {
                                $query = $query->orWhere('sucursal_name', $idSuc);
                            }
                        });
                    });
            }
        }

        $boxcuts = $boxcuts->paginate(10);

        return $boxcuts;
    }

    public function destroy(Boxcut $boxcut)
    {
        foreach ($boxcut->transactions as $tr) {
            if ($tr->file) Storage::disk('public')->delete('files/' . $tr->file);
        }
        $boxcut->transactions()->delete();
        $boxcut->delete();

        return response()->json(['msg', 'deleted']);
    }
}
