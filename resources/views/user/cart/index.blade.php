@extends('layouts.user')

<head>
    <link rel="stylesheet" href="{{ asset('css/userCart.css') }}">
    <style>
        .cart-header,
        .cart-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
        }

        .cart-header>div,
        .cart-item>div,
        .cart-item select,
        .cart-item input {
            flex: 1;
            text-align: center;
        }

        .cart-item .product-info {
            flex: 2;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-header {
            font-weight: bold;
            border-bottom: 2px solid #ccc;
        }

        .cart-item:not(:last-child) {
            border-bottom: 1px solid #eee;
        }

        .cart-item select,
        .cart-item input[type="number"] {
            width: 80px;
            margin: 0 auto;
        }

        .remove-item {
            min-width: 60px;
        }
    </style>
</head>

@section('content')
<div class="container mt-4">
    <h2>Giỏ hàng của bạn</h2>

    @if($cartItems->isNotEmpty())
    <form id="checkout-form" action="{{ route('user.checkout.index') }}" method="GET">
        <div id="cart-list">
            <!-- Header -->
            <div class="cart-header">
                <div style="position:relative; left:-10px;"><input type="checkbox" id="select-all"></div>
                <div style="position:relative; left:32px;">Sản phẩm</div>
                <div style="position:relative; left:92px;">Màu sắc</div>
                <div style="position:relative; left:76px;">Phân loại</div>
                <div style="position:relative; left:56px;">Giá</div>
                <div style="position:relative; left:44px;">Số lượng</div>
                <div style="position:relative; left:20px;">Tổng</div>
                <div style="position:relative; left:0px;">Xóa</div>
            </div>

            <style>
                input[type="checkbox"] {
                    accent-color: #45a049;
                    cursor: pointer;
                }
            </style>

            @foreach($cartItems as $item)
            <div class="cart-item" data-id="{{ $item->id }}">
                <div>
                    <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" class="select-item">
                </div>

                <div class="product-info">
                    <img src="{{ asset($item->product->image) }}" style="width:60px;height:60px;object-fit:cover;">
                    <span>{{ $item->product->name }}</span>
                </div>

                <div>
                    <select class="form-select form-select-sm cart-field"
                        data-field="color" data-id="{{ $item->id }}">
                        @foreach($item->product->details->pluck('color')->unique() as $color)
                        <option value="{{ $color }}" {{ $item->color == $color ? 'selected' : '' }}>
                            {{ $color }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select class="form-select form-select-sm cart-field"
                        data-field="variant" data-id="{{ $item->id }}">
                        @foreach($item->product->details->pluck('variant')->unique() as $variant)
                        <option value="{{ $variant }}" {{ $item->variant == $variant ? 'selected' : '' }}>
                            {{ $variant }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>{{ number_format($item->sale_price) }} VNĐ</div>

                <div>
                    <input type="number" min="1" value="{{ $item->quantity }}"
                        class="form-control form-control-sm cart-field"
                        data-field="quantity" data-id="{{ $item->id }}">
                </div>

                <div class="item-total">{{ number_format($item->sale_price * $item->quantity) }} VNĐ</div>

                <div>
                    <button type="button" class="btn btn-sm btn-danger remove-item" data-id="{{ $item->id }}">Xóa</button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Tổng cộng -->
        <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
            <div>
                <!-- <label for="select-all">Chọn tất cả</label> -->
            </div>
            <div>
                <span class="me-3">Tổng cộng: <strong id="cart-total">0 VNĐ</strong></span>
                <button type="submit" class="btn btn-success">
                    💳 Thanh toán
                </button>
            </div>
        </div>
    </form>
    @else
    <p class="text-muted">Không có sản phẩm nào trong giỏ hàng.</p>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const checkboxes = document.querySelectorAll(".select-item");
        const selectAll = document.getElementById("select-all");
        const totalEl = document.getElementById("cart-total");

        function updateTotal() {
            let sum = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    const row = cb.closest(".cart-item");
                    let price = parseInt(row.querySelector(".item-total").innerText.replace(/\D/g, "")) || 0;
                    sum += price;
                }
            });
            totalEl.innerText = new Intl.NumberFormat().format(sum) + " VNĐ";
        }

        if (selectAll) {
            selectAll.addEventListener("change", function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateTotal();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener("change", function() {
                if (!this.checked) selectAll.checked = false;
                updateTotal();
            });
        });

        document.querySelectorAll(".cart-field").forEach(el => {
            el.addEventListener("change", function() {
                let id = this.dataset.id;
                let field = this.dataset.field;
                let value = this.value;

                fetch(`/user/cart/update-field/${id}`, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            [field]: value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.closest(".cart-item").querySelector(".item-total").innerText =
                                new Intl.NumberFormat().format(data.itemTotal) + " VNĐ";
                            updateTotal();
                        }
                    });
            });
        });

        document.querySelectorAll(".remove-item").forEach(btn => {
            btn.addEventListener("click", function() {
                if (!confirm("Xóa sản phẩm này?")) return;
                let id = this.dataset.id;

                fetch(`/user/cart/remove/${id}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            let row = this.closest(".cart-item");
                            row.remove();
                            updateTotal();
                        }
                    });
            });
        });
    });
</script>
@endsection