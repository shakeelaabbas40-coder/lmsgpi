<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
    protected $redirectTo = '/home';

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

    /**
     * Validate login request allowing Registration No, Employee ID, Username, or Email.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * Resolve user by Email, Student Registration No (e.g. 2023-gpi-IT0001), Teacher Employee ID, or Username.
     */
    protected function attemptLogin(Request $request): bool
    {
        $login = trim((string) $request->input($this->username()));
        $password = (string) $request->input('password');
        $user = null;

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $user = User::whereRaw('LOWER(email) = ?', [strtolower($login)])->first();
        } else {
            $student = Student::whereRaw('LOWER(registration_number) = ?', [strtolower($login)])
                ->with('user')
                ->first();

            if ($student && $student->user) {
                $user = $student->user;
            } else {
                $teacher = Teacher::whereRaw('LOWER(employee_id) = ?', [strtolower($login)])
                    ->with('user')
                    ->first();

                if ($teacher && $teacher->user) {
                    $user = $teacher->user;
                } else {
                    $user = User::whereRaw('LOWER(name) = ?', [strtolower($login)])->first();
                }
            }
        }

        if (!$user || $user->status !== 'active' || !Hash::check($password, $user->password)) {
            return false;
        }

        $this->guard()->login($user, $request->boolean('remember'));

        return true;
    }

    /**
     * Redirect admins to the full Admin Panel, other roles to their Dashboard.
     */
    protected function redirectTo(): string
    {
        $user = auth()->user();
        if ($user && $user->isAdmin()) {
            return '/admin';
        }

        return '/home';
    }
}
