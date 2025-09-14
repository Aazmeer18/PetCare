@extends('dashboard.owner')

@section('content')

<div style="width:80vw; padding:20px; margin-left:250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">🐾 Products</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:12px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Category Filter -->
    <form method="GET" style="margin-bottom:20px;">
        <select name="category"
                style="padding:10px; border:1px solid #ccc; border-radius:6px; font-size:15px; margin-right:10px;">
            <option value="">All Categories</option>
            @foreach(['Food', 'Grooming', 'Toys', 'Accessories'] as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit"
                style="background:#3498db; color:#fff; border:none; padding:10px 16px; border-radius:6px; cursor:pointer; font-weight:600; transition:0.3s;"
                onmouseover="this.style.background='#2980b9';"
                onmouseout="this.style.background='#3498db';">
            Filter
        </button>
    </form>

    <div style="display:flex; flex-wrap:wrap; gap:20px;">
        @foreach($products as $product)
            <div style="flex:1 1 calc(33.333% - 20px); background:#fff; border:1px solid #ddd; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1); transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)';"
                 onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">

                <!-- Product Image -->
                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                     style="width:100%; height:200px; object-fit:cover;">

                <!-- Product Content -->
                <div style="padding:15px;">
                    <h3 style="font-size:18px; font-weight:700; color:#2c3e50; margin-bottom:8px;">{{ $product->name }}</h3>
                    <p style="font-size:14px; color:#7f8c8d; margin-bottom:12px;">{{ $product->description }}</p>
                    <p style="font-size:16px; font-weight:600; color:#27ae60; margin-bottom:12px;">
                        ${{ number_format($product->price, 2) }}
                    </p>

                    <div style="display:flex; gap:10px;">
                        <a href="{{ route('products.show', $product->id) }}"
                           style="background:#3498db; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none; font-size:14px; transition:0.3s;"
                           onmouseover="this.style.background='#2980b9';"
                           onmouseout="this.style.background='#3498db';">
                           🔍 View
                        </a>

                        <form action="{{ route('cart.add') }}" method="POST" style="margin:0;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit"
                                    style="background:#27ae60; color:#fff; padding:8px 14px; border:none; border-radius:6px; cursor:pointer; font-size:14px; transition:0.3s;"
                                    onmouseover="this.style.background='#1e8449';"
                                    onmouseout="this.style.background='#27ae60';">
                                🛒 Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection
