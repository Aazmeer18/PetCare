@extends('dashboard.owner')

@section('content')

<div style="width:80vw; padding:20px; margin-left:250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">🛒 My Cart</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:12px; border-radius:6px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($cartItems->count() > 0)
        <div style="background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#2c3e50; color:#fff;">
                        <th style="padding:12px; border:1px solid #ddd;">Product</th>
                        <th style="padding:12px; border:1px solid #ddd;">Price</th>
                        <th style="padding:12px; border:1px solid #ddd;">Quantity</th>
                        <th style="padding:12px; border:1px solid #ddd;">Subtotal</th>
                        <th style="padding:12px; border:1px solid #ddd;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cartItems as $item)
                        @php $subtotal = $item->quantity * $item->product->price; $total += $subtotal; @endphp
                        <tr style="background:#fff; transition:0.3s;"
                            onmouseover="this.style.background='#f9f9f9';"
                            onmouseout="this.style.background='#fff';">
                            <td style="padding:12px; border:1px solid #ddd;">{{ $item->product->name }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">${{ number_format($item->product->price, 2) }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">
                                <form action="{{ route('cart.update') }}" method="POST" style="display:flex; align-items:center; gap:8px; margin:0;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <input type="number" name="quantity" value="{{ $item->quantity }}"
                                           style="width:60px; padding:6px; border:1px solid #ccc; border-radius:4px;" min="1">
                                    <button type="submit"
                                            style="background:#3498db; color:#fff; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:13px; transition:0.3s;"
                                            onmouseover="this.style.background='#2980b9';"
                                            onmouseout="this.style.background='#3498db';">
                                        Update
                                    </button>
                                </form>
                            </td>
                            <td style="padding:12px; border:1px solid #ddd;">${{ number_format($subtotal, 2) }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">
                                <form action="{{ route('cart.remove') }}" method="POST" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <button type="submit"
                                            style="background:#e74c3c; color:#fff; padding:6px 12px; border:none; border-radius:4px; cursor:pointer; font-size:13px; transition:0.3s;"
                                            onmouseover="this.style.background='#c0392b';"
                                            onmouseout="this.style.background='#e74c3c';">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr style="background:#ecf0f1; font-weight:600;">
                        <td colspan="3" style="text-align:right; padding:12px; border:1px solid #ddd;">Total:</td>
                        <td colspan="2" style="padding:12px; border:1px solid #ddd; color:#27ae60;">
                            ${{ number_format($total, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <p style="margin-top:20px; font-size:16px; color:#7f8c8d;">
            No items in cart. <a href="{{ route('products.index') }}" style="color:#3498db; text-decoration:none;">Shop now</a>
        </p>
    @endif

</div>

@endsection
