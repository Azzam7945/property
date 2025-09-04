<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BrokerRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\UserOtp;
use App\Models\Wallet;
use Carbon\Carbon;
class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $data = $request->validated();
            $data['phone'] = convert_to_english($data['phone']);
            $data['password'] = Hash::make($data['password']);

               // إنشاء محفظة جديدة للبروكر


            if ($request->has('image')) {
                $data['image'] = FileHelper::upload('users', $request->file('image'));
            }




          $user =  User::create($data);
           // إنشاء محفظة جديدة للبروكر
           $user->wallet()->create([
            'balance' => 0,
            'status' => 'active',
            
        ]);

          if($request->has('type') && $request->input('type') == 'broker'){
            $user->update(['role'=>'broker']);




        }
            return $this->successResponse(
                __('registration_success'),
                [
                    'code' => $this->generateCode($data['phone']),
                    'phone' => $data['phone']
                ],
            );
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function sendCode(Request $request)
    {
        $phone = $request->input('phone');
        return $this->successResponse('success', ['code'=>$this->generateCode($phone),'phone'=>$phone]);
    }

    private function generateCode($phone)
    {
        $code = mt_rand(1000, 9999);
        $existingCode = UserOtp::where('phone', $phone)->first();
        if ($existingCode) {
            $existingCode->delete();
        }
        $expire_at = Carbon::now()->addMinutes(5)->toDateTimeString();
        $newOtp = UserOtp::create([
            'phone' => $phone,
            'code' => $code,
            'expire_at' => $expire_at
        ]);
        return $code;
    }

    public function verifyAccount(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'code' => 'required',
        ]);
        $otp = $this->checkCode($request->input('phone'),$request->input('code'));

        $user = User::where('phone', $request->input('phone'))->first();
        $user->verified_at = now();
        $user->save();
        $otp->delete();
        return $this->successResponse(__('account_verfied_success'));
    }
    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        try {
            if (!Auth::attempt($request->only(['phone', 'password']))) {
                return $this->errorResponse(__('invalid_credentials'), 401);
            }
            $user = User::where('phone', convert_to_english($request->phone))->first();

            if (!$user->is_active) {
                return $this->errorResponse(__('account_inactive'), 403);
            }
            if (is_null($user->verified_at)) {
                return $this->errorResponse(__('please_verfiy_your_account'), 403);
            }
            if (is_null($user->verified_at)) {
                return $this->errorResponse(__('please_verfiy_your_account'),403);
            }
            $token = $user->createToken($user->phone)->plainTextToken;
            if ($request->has('device_token')) {
                $user->update(['device_token' => $request->input('device_token')]);
            }
            return $this->successResponse(__('login_success'), [
                'user' => new UserResource($user),
                'token' => $token
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse(__('something_went_wrong'), 500);
        }
    }
    public function logout()
    {
        $user = auth()->user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }
        $user->currentAccessToken()->delete();
        return $this->successResponse(__('logout_successfully'));
    }
    public function updateDeviceToken(Request $request)
    {
        $request->validate([
            'device_token' => 'nullable',
        ]);
        try {
            $user = Auth::user();
            $user->update(['device_token' => $request->input('device_token')]);
            return $this->successResponse(__('updated_successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse('something_went_wrong', 500);
        }
    }
    private function checkCode($phone,$code){
        $otp = UserOtp::where('phone', $phone)->where('code', $code)->first();
        if (!$otp) {
            return $this->errorResponse('invalid code');
        }
        $expire_at = $otp->expire_at;
        if ($expire_at < Carbon::now()) {
            return $this->errorResponse('invalid_code');
        }
        return $otp;
    }
    public function verifyReset(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'code' => 'required',
        ]);
        $phone = $request->input('phone');
        $otp = $this->checkCode($phone,$request->input('code'));
        $otp->delete();
        return $this->successResponse(__('code_checked_success'),['phone'=>$phone]);
    }
    public function resetPassword(Request $request){
        $request->validate([
            'new_password'=>'required|min:6|confirmed'
        ]);
        $phone = $request->input('phone');
        $user = User::where('phone',convert_to_english($phone))->first();
        $user->password = Hash::make($request->input('new_password'));
        $user->save();
        return $this->successResponse('Password Updated Successfully');
    }
}
