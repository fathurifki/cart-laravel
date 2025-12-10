<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log; 

class AuthController extends Controller
{
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function showLogin()
    {

        if (session('api_token')) {
            return redirect()->route('catalog.store.index');
        }
        
        return view('catalog.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required|min:6'
        ]);

        $response = $this->apiService->login(
            $validated['username'],
            $validated['password']
        );

        Log::info('API Login Controller:', ['response' => $response]);

        if($response['success']) {
            session(['token' => $response['token']]);
            return redirect()->route('catalog.store.index')
                ->with('success', 'Login');    
        }

        return back()
            ->withErrors(['username' => 'Invalid Credentials'])
            ->withInput();
    }
}