<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // No middleware call here - middleware is set in routes
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        try {
            // Check if columns exist before updating
            $updateData = [];
            
            // Check if last_login_at column exists
            if (\Schema::hasColumn('users', 'last_login_at')) {
                $updateData['last_login_at'] = Carbon::now();
            }
            
            // Check if last_login_ip column exists
            if (\Schema::hasColumn('users', 'last_login_ip')) {
                $updateData['last_login_ip'] = $request->getClientIp();
            }
            
            // Update user if there are fields to update
            if (!empty($updateData)) {
                $user->update($updateData);
            }
            
        } catch (\Exception $e) {
            // Log error but don't break the login process
            Log::error('Login update error: ' . $e->getMessage());
        }
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}