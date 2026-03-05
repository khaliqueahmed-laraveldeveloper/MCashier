<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite; 


class AuthenticationController extends Controller
{
    //this function will redirect the user to google for authentication
   public function redirectToGoogle(){
    return Socialite::driver('google')->redirect();
   }
   //this function will handle the callback from google after authentication
   public function handleGoogleCallback(){
    try {
    
        $user = Socialite::driver('google')->stateless()->user();
        //check if the user already exists in the database by email if not found then create new user:
        $existingUser = User::where('email', $user->email)->first();
            $loginUser=User::firstOrCreate([
                'email'=>$user->email
            ],[
                'name'=>$user->name,    
                'email'=>$user->email,
                'password'=>bcrypt('password')
                
            ]);
            Auth::login($loginUser);
            
            

                // following code will hide yet maybe use it later
            // if($existingUser){
            //     //if the user already exists, log them in
            //     Auth::login($existingUser);
            // }else{
            //     //if the user does not exist, create a new user and log them in
            //     $newUser = User::create([
            //         'name' => $user->name,
            //         'email' => $user->email,
            //         'google_id' => $user->id,
            //         'avatar' => $user->avatar,
            //     ]);
            //     Auth::login($newUser);
            // }
        return redirect()->intended(route('dashboard.user'));
   }
   
    catch (RequestException $e) {
        Log::error("We get",['details'=>$e->getMessage()]);
    }}
}
