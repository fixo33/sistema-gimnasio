<?php

namespace App\Http\Controllers;

use App\Models\Boxcut;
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

            $boxcut = Boxcut::create(['registration_date' => $request->registration_date]);
            $reTrs = [];

            foreach ($request->transactions as $tr) {
                $tr['file'] = null;
                if( $tr['amount'] == '' || $tr['amount'] === 0 || $tr['amount'] === '0') continue;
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

    public function saveFiles(Request $request) {
        if ($request->file('file')) {
            $transaction = Transaction::find($request->tr_id);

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
        }
        return response()->json([
            'msg' => null
        ], 200);
    }

}
