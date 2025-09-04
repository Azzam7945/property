<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(){
        $data = Wallet::get();
        return view('admin.wallets.index',compact('data'));
    }
    public function charge(Request $request){
        $request->validate([
            'amount'=>'required',
            'description'=>'nullable',
            'transaction_date'=>'required'
        ]);
        $id = $request->input('id');

        $wallet = Wallet::find($id);
        $wallet->balance += $request->amount;
        $wallet->save();
        $transaction = Transaction::create([
            'wallet_id'=>$wallet->id,
            'amount'=>$request->amount,
            'type'=>'credit',
            'description'=>$request->description,
            'transaction_date'=>$request->transaction_date
        ]);
        toastr()->success('Wallet Charged Successfully');
        return redirect()->back();
        
    }
    public function transactions($id){
        $data = Transaction::where('wallet_id',$id)->get();
        return view('admin.wallets.transactions',compact('data'));
    }
}
