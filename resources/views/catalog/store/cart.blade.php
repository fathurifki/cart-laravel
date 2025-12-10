@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <div style="position:relative;">
        @if(count($cart) > 0)
            @php
                $total = 0;
                foreach ($cart as $item) {
                    $total += $item['quantity'] * $item['price'];
                }
            @endphp
            <div
                style="position: fixed; bottom: 70px; left: 50%; transform: translateX(-50%); width: 100%; max-width: 428px; padding: 20px; z-index: 101;">
                <div style="background:white; padding:10px; border-radius:8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 16px; font-weight: 600; color: #333;">Total to Pay:</span>
                        <span style="font-size: 24px; font-weight: bold; color: #28a745;">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        @endif

        @forelse ($cart as $item)
            <div
                style="background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 16px; margin-bottom: 16px; display: flex; gap: 16px; align-items: center;">
                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}"
                    style="width: 80px; height: 80px; object-fit: contain; background: #fafafa; border-radius: 6px; border: 1px solid #eee;">

                <div style="flex: 1;">
                    <h3 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 600;">{{ $item['title'] }}</h3>
                    <div style="color: #28a745; font-size: 18px; font-weight: bold; margin-bottom: 8px;">
                        ${{ number_format($item['price'], 2) }}
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: #666; font-size: 14px;">Quantity:
                            <strong>{{ $item['quantity'] }}</strong></span>
                        <span style="color: #333; font-size: 14px;">Subtotal:
                            <strong>${{ number_format($item['price'] * $item['quantity'], 2) }}</strong></span>
                    </div>
                </div>

                <form action="{{ route('catalog.store.cart.remove', $item['id']) }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;">
                        Remove
                    </button>
                </form>
            </div>
        @empty
            <div style="text-align: center; padding: 48px 24px; color: #888;">
                <p style="font-size: 18px; margin-bottom: 16px;">Your cart is empty</p>
                <a href="{{ route('catalog.store.index') }}"
                    style="display: inline-block; background: #007bff; color: white; padding: 12px 24px; border-radius: 6px; text-decoration: none;">
                    Continue Shopping
                </a>
            </div>
        @endforelse
    </div>
@endsection
