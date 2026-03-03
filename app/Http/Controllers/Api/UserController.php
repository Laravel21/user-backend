<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    
    public function profile(Request $request){
        return new UserResource($request->user());
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();

        $user->update($request->only([
            'name',
            'email',
        ]));

        return response()->json([
            'message' =>"Profile Updated successfully",
            'user' =>new UserResource($user)
        ]);
    }
}
