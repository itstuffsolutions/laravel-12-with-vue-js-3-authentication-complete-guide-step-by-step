<?php
 
namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
        ]);

        try{
 
        $data = $request->all();
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
 
        Auth::login($user);
    
        return response()->json([
        'user' => $user
        ], 200);
 
     
      
        } catch (QueryException  $e) {
              return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ],500);
        }
    }
    
    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 
           
            return response()->json([
                'user' => $user
            ], 200);
             
        } 
        else{ 
             return response()->json(['message'=>'Invalid credentials.'],401);
        } 
    }
 
 
      /**
     * User Profile API
     */
    public function profile(Request $request)
    {
         return response()->json([
                'message' => 'User data fetched successfully.',
                'data' => $request->user()
            ], 200);
 
       
    }
 
    /**
     * Logout API
     */
    public function logout(Request $request)
    {
         Auth::guard('web')->logout();
 
         return response()->json([
                'message' => 'User logged out successfully.',
            ], 200);
         
    }
}