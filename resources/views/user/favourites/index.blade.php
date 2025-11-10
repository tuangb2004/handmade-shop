@extends('layouts.userpage')

@section('user-content')
<div class="container mt-4">
    <h2 class="mb-4">Sản phẩm yêu thích</h2>

    @if($favourites->isEmpty())
    <p>Bạn chưa có sản phẩm yêu thích nào.</p>
    @else
    <div class="favourites-grid" style="display: grid; gap: 20px;">
        @foreach($favourites as $fav)
        @php
        $product = $fav->product;
        @endphp

        @if($product)
        <div class="favourite-card" style="display: flex; border: 1px solid #eee; border-radius: 10px; overflow: hidden; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.08); position: relative; min-height: 268px;">

            <!-- Ảnh bên trái -->
            <a href="{{ url($product->slug) }}" style="flex: 1 1 50%;">
                <img src="{{ asset($product->image ?? 'images/default.jpg') }}" alt="{{ $product->name }}" style="width: 100%; height: 286px; object-fit: cover;">
            </a>

            <!-- Thông tin bên phải -->
            <div style="flex: 1 1 50%; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; position: relative;">
                <div>
                    <!-- Tên sản phẩm -->
                    <h3 style="
    font-size: 16px; 
    font-weight: 600; 
    margin-bottom: 10px; 
    line-height: 1.2; 
    max-width: 380px; 
    white-space: nowrap; 
    overflow: hidden; 
    text-overflow: ellipsis;
">
    {{ $product->name ?? 'Tên sản phẩm' }}
</h3>


                    <!-- Giá và sale -->
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span style="color: #e74c3c; font-size: 20px; font-weight: bold;">
                                {{ number_format($product->sale_price, 0, ',', '.') }}đ
                            </span>
                            <span style="text-decoration: line-through; color: #999; font-size: 14px;">
                                {{ number_format($product->price, 0, ',', '.') }}đ
                            </span>

                            @php
                            $discount = round((($product->price - $product->sale_price) / $product->price) * 100);
                            @endphp
                            <span style="background: #e74c3c; color: #fff; font-size: 12px; padding: 2px 6px; border-radius: 4px;">
                                -{{ $discount }}%
                            </span>
                            @else
                            <span style="font-size: 18px; font-weight: bold;">
                                {{ number_format($product->price, 0, ',', '.') }}đ
                            </span>
                            @endif
                    </div>

                    <!-- Description -->
                    @if(!empty($product->description))
                    <p style="font-size: 14px; color: #555; line-height: 1.4; max-height: 60px; overflow: hidden;">
                        {{ $product->description }}
                    </p>
                    @endif
                </div>

                <!-- Nút xóa -->
                <button class="remove-favourite-btn" data-product-id="{{ $product->id }}" style="position: absolute; top: 12px; right: 12px; background: #fff; border: 1px solid #e74c3c; color: #e74c3c; border-radius: 4px; padding: 4px 8px; cursor: pointer; font-size: 12px;">
                    <i class="fal fa-trash"></i> Xóa
                </button>
            </div>
        </div>

        @endif
        @endforeach
    </div>
    @endif
</div>

<script>
    document.querySelectorAll('.remove-favourite-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;

            fetch("{{ url('/user/favourites/toggle') }}/" + productId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.closest('.favourite-card').remove();
                        alert(data.message);
                    }
                })
                .catch(err => console.error(err));
        });
    });
</script>
@endsection