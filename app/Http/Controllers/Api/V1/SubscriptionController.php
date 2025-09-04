<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\SubscriptionRequest;
use App\Http\Resources\V1\SubscriptionResource;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $subscriptions = $user->subscriptions;

        return $this->successResponse('success', ['subscriptions' => SubscriptionResource::collection($subscriptions)]);
    }

    public function requestSubscription(SubscriptionRequest $request)
    {
        $validated = $request->validated();

        $user = auth()->user();
        $plan = Plan::findOrFail($validated['plan_id']);

        $activeSubscription = $user->subscriptions()
        ->where('status_id', Subscription::STATUS_ACCEPT)
        ->whereDate('created_at', '>=', now()->subMonth()->endOfDay())
        ->first();

        if ($activeSubscription) {
            return response()->json(['error' => 'You already have an active subscription.'], 400);
        }

        if ($user->wallet->balance < $plan->price) {
            return response()->json(['error' => 'Insufficient funds'], 400);
        }


        DB::beginTransaction();
        try {

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status_id' => Subscription::STATUS_PENDING,
                
            ]);

            $this->deductFromWallet($user, $plan->price, $subscription);

            DB::commit();

            return new SubscriptionResource($subscription);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to process subscription: ' . $e->getMessage()], 500);
        }
    }

    private function deductFromWallet(User $user, int $amount, Subscription $subscription): void
    {
        $user->wallet->balance -= $amount;
        $user->wallet->save();

        $subscription->status_id = Subscription::STATUS_ACCEPT;
        $subscription->save();
    }



}









































/*
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\SubscriptionRequest;
use App\Http\Resources\V1\SubscriptionResource;
use App\Models\plan;
use App\Models\Subscription;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $subscriptions  = $user->subscriptions;

        return $this->successResponse('success',['subscrip'=>SubscriptionResource::collection($subscriptions)]);
    }





    public function requestSubscription(SubscriptionRequest $request)
    {

        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $user = auth()->user();

        $plan = plan::findOrFail($validated['plan_id']);


        //    $plan = Plan::findOrFail($request->validated('plan_id'));

       if ($user->wallet->balance < $plan->price) {
        return response()->json(['error' => 'Insufficient funds'], 400);
    }


    $this->deductFromWallet($user, $plan->price,$subscription);


        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status_id' => Subscription::STATUS_PENDING,
        ]);

        return new SubscriptionResource($subscription);
    }




    private function deductFromWallet(User $user, int $amount, Subscription $subscription): void
    {
        $user->wallet->balance -= $amount;
        $user->wallet->save();


        $Subscription->status_id = Subscription::STATUS_ACCEPT;
        $Subscription->save();



    }



}
*/













/*
    public function requestSubscription(SubscriptionRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try{
            $Subscription=Subscription::create([
                'user_id'=>auth()->id(),
                'status_id'=>Subscription::STATUS_PENDING,
                'price'=>$data['price'],
                'start_date'=>$data['start_date'],
                'end_date'=>$data['end_date'],
                'post_count'=>$data['post_count'],
            ]);

            DB::commit();
            return $this->successResponse('Subscrip requested successfully.',['Subscription'=>SubscriptionResource::collection($Subscription->load('user'))]);
        }
        catch(Exception $e){
            DB::rollBack();
            return $this->errorResponse('Failed to add Subscrip: ' . $e->getMessage(), 500);
        }
}

    }*/

 /*   public function requestSubscription(SubscriptionRequest $request)
{
    $data = $request->validated();
    $data['status_id'] = Subscription::STATUS_PENDING;
    $data['user_id'] = auth()->id();

    $subscription = Subscription::create($data);

    return new SubscriptionResource($subscription->load('user'));
}*/
















