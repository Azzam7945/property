<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\TransactionRequest;
use App\Http\Resources\V1\TransactionResource;
use App\Http\Resources\V1\WalletResource;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WalletController extends Controller

{


     public function show()
     {
         $user = auth()->user();
         $wallets = $user->wallet;

         if (!$wallets) {
            return response()->json(['message' => 'Wallet not found'], 404);
        }

         return $this->successResponse('success',['wallet'=> new WalletResource($wallets)]);

        }

        public function transactions()
        {
            // Retrieve the authenticated user
            $user = auth()->user();

            // Check if the user has an associated wallet
            if (!$user || !$user->wallet) {
                return response()->json(['message' => 'Wallet not found'], 404);
            }

            // Get the transactions related to the user's wallet
            $transactions = $user->wallet->transactions;

            // Return the transactions using a resource collection
            return $this->successResponse('success', ['transactions' => TransactionResource::collection($transactions)]);
        }




    }

     /*

     public function transactions($walletId)
     {
         $wallet = Wallet::find($walletId);

         if (!$wallet) {
             return response()->json(['message' => 'Wallet not found'], 404);
         }

         $transactions = $wallet->transactions;

       //  return response()->json(TransactionResource::collection($transactions));
         return $this->successResponse('success',['transaction'=> TransactionResource::collection($transactions)]);

     }




}




/*

     public function addBalance(TransactionRequest $request, $id)
     {
         $request->validate([
             'amount' => 'required|numeric|min:0.01',
         ]);

         $wallet = Wallet::find($id);

         if (!$wallet) {
             return response()->json(['message' => 'Wallet not found'], 404);
         }

         $wallet->balance += $request->input('amount');
         $wallet->save();

         $wallet->transactions()->create([
            'amount' => $request->input('amount'),
            'type' => 'credit',
            'description' => $request->input('description', 'Balance added'),
            'transaction_date' => $request->input('transaction_date', Carbon::now()),
        ]);

         return response()->json(['message' => 'Balance added successfully', 'wallet' => new WalletResource($wallet)]);
     }

     public function deductBalance(Request $request, $id)
     {
         $request->validate([
             'amount' => 'required|numeric|min:0.01',
         ]);

         $wallet = Wallet::find($id);

         if (!$wallet) {
             return response()->json(['message' => 'Wallet not found'], 404);
         }

         if ($wallet->balance < $request->input('amount')) {
             return response()->json(['message' => 'Insufficient balance'], 400);
         }

         $wallet->balance -= $request->input('amount');
         $wallet->save();

         $wallet->transactions()->create([
            'amount' => $request->input('amount'),
            'type' => 'debit',
            'description' => $request->input('description', 'Balance deducted'),
            'transaction_date' => $request->input('transaction_date', Carbon::now()),
        ]);


         return response()->json(['message' => 'Balance deducted successfully', 'wallet' => new WalletResource($wallet)]);
     }

*/
