<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Rules\ValidDomainRule;


class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        $username = $request->input('username');
        // $domain = explode('@', $username)[1];


        // $connectionName = DB::connection('mysql')
        //     ->table('repositories')
        //     ->where('domain', $domain)
        //     ->value('db_name');

        // if ($connectionName) {
            // config(['database.default' => $connectionName]);
            // DB::reconnect($connectionName);

            $existingUser = User::where('username', $username)->first();

            if ($existingUser) {
                return back()->withErrors('This username has already been taken.');
            }
            // dd($request->all());
            $user = $this->create($request->all());


            if ($user) {
                // session(['db_conn' => $connectionName]);
                $this->guard()->login($user);
                return redirect($this->redirectPath());
            } else {
                return back()->withErrors('Failed to register user');
            }
        // } else {
        //     return back()->withErrors('Invalid domain');
        // }
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
