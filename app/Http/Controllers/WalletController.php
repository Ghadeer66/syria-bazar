<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function getBalance(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'balance' => $user->wallet_balance ?? 0,
        ]);
    }

    public function getTransactions(Request $request)
    {
        $transactions = DB::table('wallet_transactions')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($transactions);
    }
}
