@extends('layouts.app')

@section('title', $product['title'] ?? 'Product Detail')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('catalog.store.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #333; text-decoration: none; padding: 8px 16px; border: 1px solid #ddd; border-radius: 6px; background: #fff;">
            ← Back to Home
        </a>
    </div>
    <div class="content-card" style="max-width:600px;margin:auto;padding:24px;">
        <div style="display:flex;align-items:center;gap:24px;">
            <img src="{{ $product['image'] ?? '' }}" alt="{{ $product['title'] ?? 'Product image' }}"
                 style="width:160px;max-height:220px;object-fit:contain;background:#fafafa;border-radius:8px;border:1px solid #eee;">
            <div>
                <h2 style="margin:0 0 8px 0;">{{ $product['title'] ?? 'No title' }}</h2>
                <div style="color:#888; margin-bottom:12px;">
                    Category: <span style="color:#383;text-transform:capitalize;">{{ $product['category'] ?? '-' }}</span>
                </div>
                <div style="font-size:1.2em;margin-bottom:14px;font-weight:bold;">
                    ${{ number_format($product['price'] ?? 0, 2) }}
                </div>
                @if(isset($product['rating']))
                    <div style="color:#f39c12;margin-bottom:10px;">
                        <strong>Rating:</strong>
                        {{ $product['rating']['rate'] ?? '-' }}/5
                        <span style="color:#999;">({{ $product['rating']['count'] ?? 0 }} reviews)</span>
                    </div>
                @endif
            </div>
        </div>
        <div style="margin-top:27px;font-size:1.13em;">
            <strong>Description:</strong>
            <div style="margin-top:7px;color:#222;">
                {{ $product['description'] }}
            </div>
        </div>
    </div>
@endsection