@extends('layouts.admin')
<head>
    <link rel="stylesheet" href="{{ asset('css/adminFlashSale.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">
</head>
@section('content')
<div class="container mt-4 flashsale-edit">
    <div class="ticket-header">
        <div class="ticket-title">
            <i class="bi bi-fire"></i>
            <h2>VÉ KHUYẾN MÃI ĐẶC BIỆT</h2>
            <i class="bi bi-fire"></i>
        </div>
        <div class="product-name">{{ $product->name }}</div>
    </div>
    
    <div class="ticket-container">
        <div class="ticket">
            <div class="ticket-perforation-top"></div>
            <form action="{{ route('admin.flashsale.update', $product->id) }}" method="POST" class="ticket-body">
                @csrf
                @method('PUT')
                
                <div class="ticket-content" style="height: 300px;">
                    <div class="price-section">
                        {{-- Giá gốc --}}
                        <div class="price-group">
                            <label class="price-label">
                                <i class="bi bi-tag"></i>
                                Giá gốc
                            </label>
                            <div class="price-input-wrapper">
                                <input type="number" id="price" name="price" class="price-input"
                                       value="{{ old('price', $product->price) }}" min="0" required>
                                <span class="currency">VNĐ</span>
                            </div>
                            <div class="price-display" id="priceDisplay">290.000</div>
                        </div>
                        
                        {{-- Giá khuyến mãi --}}
                        <div class="price-group sale-price-group">
                            <label class="price-label">
                                <i class="bi bi-lightning-charge"></i>
                                Giá khuyến mãi
                            </label>
                            <div class="price-input-wrapper">
                                <input type="number" id="sale_price" name="sale_price" class="price-input sale-input"
                                       value="{{ old('sale_price', $product->sale_price) }}" min="0">
                                <span class="currency">VNĐ</span>
                            </div>
                            <div class="price-display" id="salePriceDisplay">0</div>
                            <div id="discountBadge" class="discount-badge">-0%</div>
                        </div>
                    </div>
                    
                    <div class="ticket-divider"></div>
                    
                    <div class="button-section">
                        <a style="height: 28px;" href="{{ route('admin.flashsale.index') }}" class="btn btn-back">
                            <i class="bi bi-arrow-left"></i>
                            Quay lại
                        </a>
                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-check-circle"></i>
                            Lưu thay đổi
                        </button>
                    </div>
                </div>
            </form>
            <div class="ticket-perforation-bottom"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const priceInput = document.getElementById('price');
    const salePriceInput = document.getElementById('sale_price');
    const priceDisplay = document.getElementById('priceDisplay');
    const salePriceDisplay = document.getElementById('salePriceDisplay');
    const discountBadge = document.getElementById('discountBadge');
    const saleGroup = document.querySelector('.sale-price-group');

    // Format number with dots
    function formatCurrency(number) {
        return new Intl.NumberFormat('vi-VN').format(number);
    }

    function updateDisplay() {
        const price = parseFloat(priceInput.value) || 0;
        const salePrice = parseFloat(salePriceInput.value) || 0;
        
        // Update display
        priceDisplay.textContent = formatCurrency(price);
        salePriceDisplay.textContent = formatCurrency(salePrice);
        
        // Calculate and update discount
        if (price > 0 && salePrice > 0 && salePrice < price) {
            const percent = Math.round((price - salePrice) / price * 100);
            discountBadge.textContent = `-${percent}%`;
            discountBadge.style.display = "flex";
            
            // Remove existing effect classes
            saleGroup.classList.remove('ice-effect', 'warm-effect', 'fire-effect');
            discountBadge.classList.remove('ice-badge', 'warm-badge', 'fire-badge');
            
            // Add appropriate effect class
            if (percent < 10) {
                saleGroup.classList.add('ice-effect');
                discountBadge.classList.add('ice-badge');
            } else if (percent >= 10 && percent < 30) {
                // Normal effect (no additional class)
            } else if (percent >= 30 && percent < 50) {
                saleGroup.classList.add('warm-effect');
                discountBadge.classList.add('warm-badge');
            } else if (percent >= 50) {
                saleGroup.classList.add('fire-effect');
                discountBadge.classList.add('fire-badge');
            }
        } else {
            discountBadge.style.display = "none";
            saleGroup.classList.remove('ice-effect', 'warm-effect', 'fire-effect');
            discountBadge.classList.remove('ice-badge', 'warm-badge', 'fire-badge');
        }
    }

    priceInput.addEventListener('input', updateDisplay);
    salePriceInput.addEventListener('input', updateDisplay);
    
    // Initialize display
    updateDisplay();
});
</script>
@endsection