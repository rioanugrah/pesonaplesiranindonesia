<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/dashboard';
    protected $maxAttempts = 3;
    protected $decayMinutes = 2;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ],[
            'email.required' => 'Email Wajib Diisi',
            'email.email' => 'Email hanya menggunakan @',
            'email.max' => 'Email maksimal 255 karakter',
            'password.required' => 'Password Wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]);
    }

    // protected function redirectTo()
    // {
    //     $user = auth()->user();

    //     return match (true) {
    //         $user->hasRole('Administrator') => 'admin/dashboard',
    //         $user->hasRole('Users')       => 'b/dashboard',
    //         default                       => '/',
    //     };
    // }

    protected function authenticated(Request $request, $user)
    {
        // return redirect('/dashboard');
        // return redirect()->intended('');

        // if (\Auth::user()->hasRole('Administrator')) {
        //     return redirect(route('admin.dashboard'));
        // }elseif(\Auth::user()->hasRole('Partnership')) {
        //     return redirect(route('member.dashboard'));
        // }
        // else{
        //     return redirect(route('users.bookings.index'));
        // }
        return match (true) {
            $user->hasRole('Administrator') => redirect()->route('admin.dashboard'),
            $user->hasRole('Users')         => redirect()->route('users.b.home'),
            default                         => redirect()->route('frontend.index'),
        };
    }

    public function logout(Request $request)
    {
        \Auth::logout(); // Use the Auth facade to log out the user

        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate the CSRF token for security

        return redirect(route('frontend.index')); // Redirect to your desired URL (e.g., '/login')
    }
}
