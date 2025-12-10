@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div>
        <form action="{{ route('catalog.store.index') }}" method="GET">
            <input placeholder="Search the item" type="text" name="search" value="{{ $search ?? '' }}" />
        </form>
    </div>
    <div
        style="margin-top: 10px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; height: 100%; align-items: start;">
        {{-- Example grid items with image, name, and price --}}
        @forelse ($products as $product)
            <div
                style="background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; align-items: flex-start; max-height: 320px; overflow: hidden;">
                <a href="{{ route('catalog.store.detail', $product['id']) }}"
                    style="text-decoration: none; color: inherit; width: 100%;">
                    <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}"
                        style="width: 100%; height: 120px; object-fit: contain; border-radius: 6px; margin-bottom: 12px;">
                    <div
                        style="font-weight: 600; margin-bottom: 1px; max-height: 44px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; width: 100%;">
                        {{ $product['title'] }}</div>
                </a>
                <div style="color: #28a745; font-size: 16px; margin-bottom: 2px;">
                    ${{ number_format($product['price'] ?? 0, 2) }}</div>
                <div style="font-size: 15px; color: #ffbb00; margin-bottom: 2px;">
                    <span style="font-weight: bold; font-size: 17px;">&#9733;</span> {{ $product['rating']['rate'] ?? '-' }}
                    <span style="color: #555; font-size: 14px; margin-left: 8px;">{{ $product['rating']['count'] ?? 0 }}
                        Sold</span>
                </div>
                <form class="add-to-cart-form" data-product-id="{{ $product['id'] }}"
                    action={{ route('catalog.store.cart.add', $product['id']) }} method="POST">
                    @csrf
                    <button class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                </form>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; color: #888;">No items found.</div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const button = this.querySelector('button');
                const productId = form.dataset.productId;
                const originalText = button.textContent;

                button.disabled = true;
                button.textContent = 'Adding...';

                try {
                    const formData = new FormData(this);
                    const response = await fetch(`/catalog/store/cart/${productId}`, {
                        method: "POST",
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })

                    console.log("🚀 ~ file: index.blade.php:55 ~ response:", response)
                    const data = await response.json();
                    console.log("🚀 ~ file: index.blade.php:64 ~ data:", data)
                    if (data['success']) {
                        button.textContext = 'Added!';
                        button.style.backgroundColor = '#28a745';

                        setTimeout(() => {
                            button.textContent = originalText;
                            button.style.backgroundColor = '';
                            button.disabled = false;
                        }, 2000);
                    } else {
                        alert(data.message || 'Failed to add item to cart');
                        button.disabled = false;
                        button.textContent = originalText;
                    }
                } catch (error) {
                    alert('An error occurred. Please try again.');
                    button.disabled = false;
                    button.textContent = originalText;
                }
            })
        })
    </script>
@endpush
