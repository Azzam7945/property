<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\changePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function getProfile(){
    $user = auth()->user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }
    return $this->successResponse(__('data_reterived_successfully'),['user'=>new UserResource($user)]);
    }
    public function updateProfile(UpdateProfileRequest $request)
    {
        $data = $request->validated();
        $data['phone'] = convert_to_english($data['phone']);
        $user = auth()->user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }
        if ($request->hasFile('image')) {
                $data['image'] = FileHelper::update('users', $request->file('image'), $user->image);
        }
        $updatedUser = $user->update($data);
        return $this->successResponse(__('updated_successfully'), ['user' => new UserResource($user)]);
}
    public function changePassword(changePasswordRequest $request)
    {

        $user = auth()->user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return $this->errorResponse(__('current_password_incorrect'));
        }
        $user->update([
            'password' => Hash::make($request->input('new_password'))
        ]);
        return $this->successResponse(__('updated_successfully'));
    }

}
