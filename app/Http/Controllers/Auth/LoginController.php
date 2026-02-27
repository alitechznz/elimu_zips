<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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
    protected $redirectTo = '/';

    /**
     * Maximum login attempts allowed
     */
    const MAX_LOGIN_ATTEMPTS = 3;

    /**
     * Lock duration in minutes
     */
    const LOCK_DURATION = 30;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function showLoginForm()
    {
        $slides = Slide::where('status', 'active')->latest()->get();
        return view('auth.login', compact('slides'));
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // Check if user exists and is blocked
        $user = User::where('email', $request->email)->first();

        if ($user && $user->isLoginBlocked()) {
            $remainingTime = $user->getRemainingBlockTime();
            return back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    // 'email' => "Your account is temporarily locked. Please try again in {$remainingTime} minutes.",
                    'email' => "Your account is locked. Please contact with administrator.",
                ]);
        }

        // If the class is using the ThrottlesLogins trait, we can call the
        // throttle login method to see if we should throttle this request.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        // Try to authenticate
        if ($this->attemptLogin($request)) {
            // Reset login attempts on successful login
            if ($user) {
                $user->resetLoginAttempts();
            }

            return $this->sendLoginResponse($request);
        }

        // Failed login attempt - increment counter
        if ($user) {
            $user->incrementLoginAttempts();

            if ($user->login_attempts >= self::MAX_LOGIN_ATTEMPTS) {
                $user->blockLogin(self::LOCK_DURATION);

                return back()
                    ->withInput($request->only($this->username(), 'remember'))
                    ->withErrors([
                        'email' => "Too many failed login attempts. Your account is temporarily locked. Please try again in " . self::LOCK_DURATION . " minutes.",
                    ]);
            }

            $remainingAttempts = self::MAX_LOGIN_ATTEMPTS - $user->login_attempts;
            return back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    'email' => "Invalid credentials. You have {$remainingAttempts} attempt(s) remaining before your account is locked.",
                ]);
        }

        // User not found, don't reveal that the email doesn't exist for security
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
