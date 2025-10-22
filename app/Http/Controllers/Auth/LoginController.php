<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Validation\ValidationException;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // If the user is not authenticated, allow them to view the login form
        if (!Auth::check()) {
            return view('auth.login');
        }

        // If the user is authenticated, redirect them to the home page
        return redirect()->route('home'); // Or any route you want for authenticated users
    }



    public function login(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'login' => 'required|string', // can be name or email
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ]);

        // Step 2: Verify reCAPTCHA
        $client = new \GuzzleHttp\Client(['verify' => false]); // disable SSL verification in local
        $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
            'form_params' => [
                'secret' => env('NOCAPTCHA_SECRET'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ],
        ]);

        $body = json_decode((string) $response->getBody());
        if (!($body->success ?? false)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'g-recaptcha-response' => 'Captcha verification failed.',
            ]);
        }

        // Step 3: Find user by name or email
        $user = User::where('name', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        $errors = [];

        if (!$user) {
            $errors['login'] = 'User not found.';
        } elseif (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            $errors['password'] = 'Password does not match.';
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }

        // Step 4: Check if user is active
        if (!$user->active) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'login' => 'Your account is banned. Please contact support.',
            ]);
        }

        // Step 5: Login the user
        \Illuminate\Support\Facades\Auth::login($user, $request->has('remember'));
        return redirect()->route('home');
    }





    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
