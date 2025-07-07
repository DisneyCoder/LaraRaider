<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\LoginNeedsVerification;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function submit(Request $request)
    {
        // Validate the email
        $request->validate([
            'email' => 'required|email',
        ]);

        // Find or create a user model
        $user = User::firstOrCreate([
            'email' => $request->email,
        ]);

        // Send user an OTP via email
        $user->notify(new LoginNeedsVerification());

        // Return back response
        return response()->json([
            'message' => 'Verification email sent successfully',
        ]);
    }

    public function verify(Request $request){
        //validate data
        $request->validate([
            'email'=>'required|email',
            'login_code'=>'required|numeric'
        ]);
        //find the user
        $user = User::where('email',$request->email)
            ->where('login_code', $request->login_code)
            ->first();
        //validate user otp with input
        if($user){
            $user->update([
                'login_code'=>null
            ]);
            return $user->createToken($request->login_code)->plainTextToken;
        }

        //If user not found

        return response()->json([
            'message'=>'Invalid verification code.'
        ],401);


    }
}
