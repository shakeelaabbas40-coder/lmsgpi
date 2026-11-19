<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        $departments = Department::all();
        return view('auth.register', compact('departments'));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'department_id' => ['required', 'exists:departments,id'],
            'year' => ['required', 'in:1st Year,2nd Year,3rd Year'],
        ], [
            'department_id.required' => 'Please select your Technology / Department.',
            'year.required' => 'Please select your Class / Year (1st Year, 2nd Year, or 3rd Year).',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'status' => 'active',
        ]);

        if (!empty($data['department_id'])) {
            $department = Department::find($data['department_id']);
            $deptCode = $department ? $department->code : 'GPI';
            $count = Student::where('department_id', $data['department_id'])->count() + 1;
            $rollNo = str_pad((string)$count, 2, '0', STR_PAD_LEFT);
            $regNo = "GPI-{$deptCode}-" . date('Y') . "-{$rollNo}";

            Student::create([
                'user_id' => $user->id,
                'department_id' => $data['department_id'],
                'roll_number' => $rollNo,
                'registration_number' => $regNo,
                'year' => $data['year'] ?? '1st Year',
                'session' => date('Y') . '-' . (date('Y') + 3),
            ]);
        }

        return $user;
    }
}
