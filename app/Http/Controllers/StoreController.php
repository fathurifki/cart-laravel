<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log; 

class StoreController extends Controller
{
    private $apiService;
    
    public function __construct(ApiService $apiService)
    {    
        $this->apiService = $apiService;
    }

    public function index(Request $request)
    {
        
        if (!session('api_token')) {
            return redirect()->route('catalog.auth.login')
            ->with('error', 'Please login to access the store');
        }
        
        $response = $this->apiService->getProduct();

        $search = $request->get('search', '');
        
        $products = $response ?? [];
        
        if($search) {
            $products = array_filter($response, function ($product) use ($search) {
                return stripos($product['title'], $search) !== false;
            });
            $products = array_values($products);
        }
        
        Log::info('STORE CONTROLLER:', ['search' => $search]);

        return view('catalog.store.index', [
            'products' => $products ?? [],
            'search' => $search ?? ''
        ]);
    }

    public function cart()
    {
        if (!session('api_token')) {
            return redirect()->route('catalog.auth.login')
            ->with('error', 'Please login to access the store');
        }

        $cart = session('cart', []);

        return view('catalog.store.cart', [
            'cart' => $cart
        ]);
    }

    public function profile($id) {
        if (!session('api_token')) {
            return redirect()->route('catalog.auth.login')
            ->with('error', 'Please login to access the store');
        }

        $profile = $this->apiService->getProfile($id);

        return view('catalog.store.profile', ['profile' => $profile]);
    }

    public function removeCart($id)
    {
        if (!session('api_token')) {
            return redirect()->route('catalog.auth.login')
            ->with('error', 'Please login to access the store');
        }

        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        } 

        return redirect()->route('catalog.store.cart')
            ->with('success', 'Item remove form cart');
    }

    public function getDetailItem($id) {

        if (!session('api_token')) {
            return redirect()->route('catalog.auth.login')
            ->with('error', 'Please login to access the store');
        }
        
        $response = $this->apiService->getDetailProduct($id);

        $product = $response;

        if (!$product) {
            return redirect()->route('catalog.store.index')
                ->with('error', 'Product not found');
        }

      
        return view('catalog.store.detail', [
            'product' => $product
        ]);
    }

    public function addToCart($id, Request $request) {
        
        $item = $this->apiService->getDetailProduct($id);
        
        $cart = session('cart', []);
    

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = [
                'id' => $item['id'],
                'title' => $item['title'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => 1
            ];
        }

        session(['cart' => $cart]);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Success Add To Cart',
            ]);
        }

        return back()->with('success', 'Success Add To Cart');
    }
}