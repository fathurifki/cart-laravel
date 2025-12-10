<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; 


class ApiService 
{
    private $baseUrl;
    private $token;

    public function __construct()
    {
        $this->baseUrl = "https://fakestoreapi.com/";
        $this->token = session('api_token');
    }

    public function setToken ($token)
    {
        $this->token = $token;
        session(['api_token' => $token]);
    }

    public function getToken ()
    {
        return $this->token ?? session('api_token');
    }

    private function makeRequest($method, $endpoint, $data = [])
    {
        try {
            $url = $this->baseUrl . $endpoint;
            $request = Http::timeout(10);

            if($this->token) {
                $request->withToken($this->token);
            }

            $response = match($method) {
                'GET' => $request->get($url, $data),
                'POST' => $request->post($url, $data),
                'PUT' => $request->put($url, data),
                'DELETE' => $request->delete($url),
                default => throw new \Exception("Unsupported method: $method")
            };

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status()
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
                'status' => $response->status()
            ];
        } catch (\Throwable $e) {
            Log::error('API Request Failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function login($username, $password)
    {
        $response = $this->makeRequest("POST", "auth/login", [
            'username' => $username,
            'password' => $password
        ]);

        Log::info('API Login Response:', ['response' => $response]);

        if ($response['success']) {
            $token = $response['data']['token'];
            $this->setToken($token);

            return [
                'success' => true,
                'token' => $token
            ];
        }

        return $response;
    }

    public function getProduct($name = null)
    {
        $response = $this->makeRequest("GET", "products", [
            'name' => $name
        ]);

        if ($response['success'] && session()->has('token')) {
            return $response['data'];
        }

    }

    public function getDetailProduct($id)
    {
        $response = $this->makeRequest("GET", "products/{$id}");

        Log::info('Api service:', ['response' => $response]);

        if ($response['success'] && session()->has('token')) {
            return $response['data'];
        }

    }

    public function getProfile($id) {
        $response = $this->makeRequest("GET", "/users/{$id}");

        Log::info('Api service:', ['response' => $response]);

        if ($response['success'] && session()->has('token')) {
            return $response['data'];
        }
    }
}