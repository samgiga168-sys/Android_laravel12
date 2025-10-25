<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class AuthManager extends Controller
{
    //
    function register(Request $request) {
        $validate = Validator::make($request->all(),
        [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validate->errors()->getMessages()
                ], 200);
        }

        $validated = $validate->validated();

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        if($user->save()){
             return response()->json(
                [
                    "status" => "success",
                    "message" => "User created successfully",
                ], 200);
        }
         return response()->json(
            [
                "status" => "error",
                "message" => "Unknown error occurred",
            ], 200);
    }

    function login(Request $request) {
        $validate = Validator::make($request->all(),
        [
            'email' => 'required',
            'password' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(
                [
                    "status" => "error",
                    "message" => $validate->errors()->getMessages()
                ], 200);
        }

        $validated = $validate->validated();

        if(Auth::attempt(['email' => $validated['email'],
            'password' => $validated['password']])) {
            $user = Auth::user();
            $user->tokens()->where("name", "mobile_token")->delete();
            $token = $user->createToken('mobile_token')->plainTextToken;
            return response()->json(
                [
                    "status" => "success",
                    "data" => ['user' => $user, 'token' => $token],
                    "message" => "Logged in successfully",
                ], 200);
        }
        return response()->json(
            [
                "status" => "error",
                "message" => "Unknown error occurred",
            ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email tidak terdaftar di sistem kami.',
            ], 200);
        }

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json([
                'status' => 'success',
                'message' => 'Link reset password berhasil dikirim ke email Anda.',
            ], 200)
            : response()->json([
                'status' => 'error',
                'message' => 'Gagal mengirim link reset password.',
            ], 200);
    }


}
