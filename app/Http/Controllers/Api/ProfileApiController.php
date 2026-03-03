<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileApiController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'user'=>$request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' =>   'sometimes|string|max:255',
            'email' =>'sometimes|string|unique:user',
            'password' =>'nullable|min:6|confirmed'
        ]);

       if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
    $user->update($validated);

    return response()->json([
        'message' =>'Profile Updated Successfully',
        'user' => $user
    ]);
}
}