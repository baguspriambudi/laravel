<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function login(Request $request): Response
    {
        return response()->view('user.login', [
            'title' => 'Login Management'
        ]);
    }

    public function doLogin(Request $request): Response|RedirectResponse
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // validate input
        // $request->validate([
        //     'username' => 'required|string',
        //     'password' => 'required|string',
        // ]);
        if (empty($username) || empty($password)) {
            return response()->view('user.login', [
                'title' => 'Login Management',
                'error' => 'Username and password are required.'
            ]);
        }

        if ($this->userService->login($username, $password)) {
            $request->session()->put('user', $username);
            return redirect("/");
        }

        return response()->view('user.login', [
            'title' => 'Login Management',
            'error' => 'Invalid username or password.'
        ]);
    }

    public function doLogout(Request $request)
    {
        $request->session()->forget('username');
        return redirect('/');
    }
}
