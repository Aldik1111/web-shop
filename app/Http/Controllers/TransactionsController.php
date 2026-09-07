<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use App\TransactionType;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function history(){
        $user = auth()->user();
        $transaction = Transactions::query()
            ->where('sender_id', $user->id)
            ->orWhere('recepient_id', $user->id)
            ->with(['sender', 'recepient', 'order'])
            ->latest()
            ->get();

            return view('transactions.history')->with('transactions', $transaction);
    }

    public function deposit(){
        $user = auth()->user();
        $money = $user->money;
        return view('transactions.deposit')->with('money', $money);
    }

    public function addDeposit(Request $request){
        $user = auth()->user();
        $user->money += $request->money;
        $user->save();
            Transactions::create([
                'sender_id' => $user->id,
                'recepient_id' => $user->id,
                'order_id' => null,
                'type' => TransactionType::Deposit,
                'amount' => $request->money,
            ]); 
        return redirect()->back()->with('success', 'Money added. You rich :DDD');
    }
}
