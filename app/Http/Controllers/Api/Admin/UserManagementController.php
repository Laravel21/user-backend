<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    
    public function index()
    {
        $users = User::orderBy('id','desc')->paginate(10);
        return UserResource::collection($users);
    }

    public function show($id)
    {
        $users = User::findorfail($id);
        return new UserResource($users);
    }

    /**Create User */

    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required|string|max:255',
            'email' =>'required|email|unique:users',
            'password' =>'required|min:6',
            'role' => 'required|in:admin,manager,user',
        ]);
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return response()->json([
            'message' => 'User Created sucessfully',
            'user'   => new UserResource($user)
        ],201);
    }

    public function update(Request $request, $id){
        $user = User::findorfail($id);

        $request->validate([
            'name' =>'required|string|max:255',
            'email' =>'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin:,manager,user',
        ]);
        $user->update($request->only([
            'name','email','role'
        ]));

        return response()->json([
            'message' => ' User Updated successfully',
            'user' =>new UserResource($user)
        ]);
    }

    /**Delete User**/

    public function destroy($id){
        User::findorfail($id)->delete();

        return response()->json([
            'message' =>'User Deleted successfully'
        ]);
    }

    public function search(Request $request){
        $users = User::where('name','like',"%{$request->q}%")
                ->orwhere('email','like',"%{$request->q}%")
                ->orwhere('role',$request->q)
                ->paginate(10);

                return UserResource::collection($users);
    }
}
