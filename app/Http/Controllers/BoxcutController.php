<?php

namespace App\Http\Controllers;

use App\Models\Boxcut;
use App\Models\Transaction;
use Illuminate\Http\Request;

class BoxcutController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->all();
        $boxcut = Boxcut::create(['registration_date' => $data['registration_date']]);

        foreach ($data['transactions'] as $tr) {
            if( $tr['amount'] == '' || $tr['amount'] === 0 || $tr['amount'] === '0') continue;
            $transaction = new Transaction($tr);
            $transaction->user_id = auth()->user()->id;
            $transaction->boxcut_id = $boxcut->id;
            $transaction->save();
        }
        return response()->json(['request' => $request->all(), 'boxcut' => $boxcut], 200);
    }

}
