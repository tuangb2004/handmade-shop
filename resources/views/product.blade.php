@extends('layouts.user')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>

{{-- Breadcrumb --}}
<div class="breadcrumb" style="font-size:14px;">
    <!-- Trang chủ -->
    <a href="{{ url('/') }}" style="color:green;">Trang chủ</a> &gt;

    @if($product->category)
    <!-- Category hiện tại -->
    <a href="{{ url('/category/' . $product->category->id) }}" style="color:green;">
        {{ $product->category->name }}
    </a> &gt;
    @endif

    <!-- Tên sản phẩm -->
    <span>{{ $product->name }}</span>
</div>

<div class="product-container">

    <!-- START: MAIN PRODUCT -->
    <div class="main-products" style="width:1200px; margin:0 auto; display:flex; background:#fff; padding: 12px; border-radius: 8px; gap:24px;">
        {{-- Images --}}
        <div class="product-images">
            <div class="main-image">
                <img id="mainImage" src="{{ asset($product->image ?? 'images/default.jpg') }}" alt="{{ $product->name }}">
            </div>

            <div class="thumbnail-wrapper" id="thumbnailWrapper">
                {{-- Ảnh chính --}}
                <div class="thumb-item" data-color="">
                    <img src="{{ asset($product->image ?? 'images/default.jpg') }}" draggable="false" onclick="setMainImage(this)">
                </div>

                {{-- Ảnh phụ --}}
                @if(!empty($productImages) && $productImages->count())
                @foreach($productImages as $pi)
                @for($i = 1; $i <= 8; $i++)
                    @php $imgField='image_' .$i; @endphp
                    @if(!empty($pi->$imgField))
                    <div class="thumb-item" data-color="{{ $pi->color }}" data-image-number="{{ $i }}">
                        <img src="{{ asset($pi->$imgField) }}" draggable="false" onclick="setMainImage(this)">
                    </div>
                    @endif
                    @endfor
                    @endforeach
                    @endif
            </div>
        </div>
        {{-- Product details --}}
        <div class="product-details">
            <h3>{{ $product->name }}</h3>

            @php
            $rating = $product->rating ?? 0;
            $ratingCount = $product->rating_count ?? 0;

            // Rút gọn số lượng đánh giá
            if ($ratingCount >= 1000) {
            $formattedCount = number_format($ratingCount / 1000, 1) . 'k';
            $formattedCount = str_replace('.0', '', $formattedCount);
            } else {
            $formattedCount = $ratingCount;
            }
            @endphp

            <div class="product-rating" style="display: flex; align-items: center; margin-bottom: -10px;">
                {{-- Số rating --}}
                <span style="margin-right: 6px;">{{ $rating }}</span>

                {{-- Sao --}}
                <span style="display: flex;">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <=floor($rating))
                        <span style="color: #f5c518; margin-right: {{ $i == 5 ? '16px' : '0' }};">&#9733;</span>
                @else
                <span style="color: #ccc; margin-right: {{ $i == 5 ? '16px' : '0' }};">&#9733;</span>
                @endif
                @endfor
                </span>

                {{-- | --}}
                <span style="margin-right: 16px;">|</span>

                {{-- Số lượng đánh giá --}}
                <span>{{ $formattedCount }} Đánh giá</span>
            </div>

            <div class="price-container" style="display: flex; align-items: center; gap: 20px;">
                @if($product->sale_price && $product->sale_price < $product->price)
                    <div class="price-sale" style="font-weight: bold;">
                        {{ number_format($product->sale_price,0,',','.') }}đ
                    </div>
                    <div class="price-old" style="text-decoration: line-through; color: #888;">
                        {{ number_format($product->price,0,',','.') }}đ
                    </div>
                    <div class="discount" style="background: #28a745; color: #fff; padding: 2px 6px; border-radius: 8px; font-size: 0.85em; width: fit-content;">
                        -{{ round((($product->price - $product->sale_price)/$product->price)*100) }}%
                    </div>
                    @else
                    <div class="price-sale" style="font-weight: bold; color: #333;">
                        {{ number_format($product->price,0,',','.') }}đ
                    </div>
                    @endif
            </div>

            @php
            $firstVariant = $productVariants->first();
            @endphp

            <div class="description">
                {{ $product->description ?? 'No description available for this product.' }}

                @if($firstVariant && ($firstVariant->length || $firstVariant->width || $firstVariant->weight))
                <div class="size-info" id="sizeInfo">
                    @if($firstVariant->length)
                    Chiều Dài: <span id="lengthDisplay">{{ $firstVariant->length }}</span> cm |
                    @endif
                    @if($firstVariant->width)
                    Chiều Rộng: <span id="widthDisplay">{{ $firstVariant->width }}</span> cm |
                    @endif
                    @if($firstVariant->weight)
                    Cân Nặng: <span id="weightDisplay">{{ $firstVariant->weight }}</span> g
                    @endif
                </div>
                @endif
            </div>


            @if(!empty($productVariants) && $productVariants->count())
            <div class="variant-select">
                <select name="color" id="colorSelect" required>
                    <option value="">Chọn màu</option>
                    @foreach($productVariants->unique('color') as $index => $variant)
                    <option value="{{ $variant->color }}" data-index="{{ $index + 1 }}">{{ $variant->color }}</option>
                    @endforeach
                </select>

                <select name="variant" id="variantSelect" required>
                    <option value="">Chọn loại</option>
                    {{-- JS sẽ điền các option đúng màu --}}
                </select>
            </div>

            <script>
                const mainImage = document.getElementById('mainImage');
                const variantSelect = document.getElementById('variantSelect');
                const colorSelect = document.getElementById('colorSelect');

                // Lấy tất cả thumbnail, bỏ qua ảnh chính (thumbnail đầu)
                const thumbs = Array.from(document.querySelectorAll('#thumbnailWrapper .thumb-item img')).slice(1);

                // Click thumbnail vẫn đổi ảnh chính
                thumbs.forEach(img => {
                    img.addEventListener('click', function() {
                        mainImage.src = this.src;
                    });
                });

                // Lấy tất cả variants từ Blade thành JS
                const variants = @json($productVariants-> map(fn($v) => [
                    'color' => $v-> color,
                    'variant' => $v-> variant
                ]));


                colorSelect.addEventListener('change', function() {
                    const selectedIndex = this.selectedIndex - 1; // trừ 1 vì option đầu là "Chọn màu"
                    const selectedColor = this.value;

                    // 1. Điền variant select
                    const filteredVariants = variants.filter(v => v.color === selectedColor);
                    variantSelect.innerHTML = '<option value="">Chọn loại</option>';
                    filteredVariants.forEach(v => {
                        const option = document.createElement('option');
                        option.value = v.variant;
                        option.textContent = v.variant;
                        variantSelect.appendChild(option);
                    });

                    // 2. Đổi ảnh chính theo thứ tự color → thumbnail
                    if (selectedIndex >= 0 && thumbs[selectedIndex]) {
                        mainImage.src = thumbs[selectedIndex].src;
                    } else {
                        mainImage.src = '{{ asset($product->image ?? "images/default.jpg") }}';
                    }
                });
            </script>
            @endif

            <!-- Ô chọn số lượng -->
            <div style="margin-bottom:12px; display:flex; align-items:center; gap:12px;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <label for="quantity" style="font-weight:500;">Số lượng</label>
                    <div style="display:flex; align-items:center; border:1px solid #ccc; border-radius:4px; overflow:hidden;">
                        <button type="button" id="decrease"
                            style="background:#fff; border:none; border-right:1px solid #ccc; width:36px; height:38px; cursor:pointer; font-size:18px; font-weight:bold;">-</button>
                        <input type="number" id="quantity" name="quantity" value="1" min="1"
                            style="width:60px; height:38px; text-align:center; border:none; font-size:14px; outline:none; background:transparent;">
                        <button type="button" id="increase"
                            style="background:#fff; border:none; border-left:1px solid #ccc; width:36px; height:38px; cursor:pointer; font-size:18px; font-weight:bold;">+</button>
                    </div>
                </div>
                <span id="stock-info" style="font-size:14px; color:#555;">Tồn kho: --</span>
            </div>


            <style>
                /* Ẩn nút mũi tên mặc định của input number */
                input[type=number]::-webkit-inner-spin-button,
                input[type=number]::-webkit-outer-spin-button {
                    -webkit-appearance: none;
                    margin: 0;
                }

                input[type=number] {
                    -moz-appearance: textfield;
                }
            </style>

            <div style="display:flex; gap:12px; align-items:center;">
                <!-- Form Thêm vào giỏ hàng -->
                <form action="{{ route('user.cart.add', $product->slug) }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <input type="hidden" name="color" id="selectedColor">
                    <input type="hidden" name="variant" id="selectedVariant">
                    <input type="hidden" name="quantity" id="selectedQuantity">
                    <button type="submit" class="add-to-cart-btn"
                        style="display:flex; align-items:center; gap:8px; border:0.5px solid #4CAF50; background:#fff; color:#4CAF50; padding:14px 20px; border-radius:6px; cursor:pointer; font-size:15px; font-weight:600; min-height:48px;">
                        <i class="fal fa-shopping-cart"></i> Thêm Vào Giỏ Hàng
                    </button>
                </form>

                <!-- Form Mua Ngay -->
                <form action="{{ route('user.cart.add', $product->slug) }}" method="POST" class="buy-now-form">
                    @csrf
                    <input type="hidden" name="color" id="selectedColor2">
                    <input type="hidden" name="variant" id="selectedVariant2">
                    <input type="hidden" name="redirect_to_checkout" value="1">
                    <button type="submit"
                        style="border:none; background:#4CAF50; color:#fff; padding:14px 22px; border-radius:6px; cursor:pointer; font-size:15px; font-weight:600; min-height:48px;">
                        Mua Ngay
                    </button>
                </form>
            </div>
            <style>
                /* Toast thông báo */
                .toast {
                    position: fixed;
                    top: 20px;
                    right: -350px;
                    background: #ff4d4f;
                    color: #fff;
                    padding: 12px 20px;
                    border-radius: 8px;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                    font-size: 15px;
                    z-index: 9999;
                    opacity: 0;
                    transition: all 0.5s ease;
                }
                .toast.show {
                    right: 20px;
                    opacity: 1;
                }
            </style>

            <div id="toast" class="toast"></div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const quantityInput = document.getElementById('quantity');
                    const colorSelect = document.getElementById('colorSelect');
                    const variantSelect = document.getElementById('variantSelect');
                    const stockInfo = document.getElementById('stock-info');
                    
                    // Các trường ẩn
                    const selectedColorInput = document.getElementById('selectedColor');
                    const selectedVariantInput = document.getElementById('selectedVariant');
                    const selectedColorInput2 = document.getElementById('selectedColor2');
                    const selectedVariantInput2 = document.getElementById('selectedVariant2');

                    const addToCartBtn = document.querySelector('.add-to-cart-btn');
                    const buyNowBtn = document.querySelector('.buy-now-form button');

                    // Biến thể kèm stock từ Blade
                    const variants = @json($variantData);

                    let currentStock = 0;

                    function showToast(message) {
                        const toast = document.getElementById("toast");
                        toast.textContent = message;
                        toast.classList.add("show");

                        setTimeout(() => {
                            toast.classList.remove("show");
                        }, 2500);
                    }

                    function updateStock() {
                        const selectedColor = colorSelect.value;
                        const selectedVariant = variantSelect.value;

                        // Cập nhật các trường ẩn
                        selectedColorInput.value = selectedColor;
                        selectedVariantInput.value = selectedVariant;
                        selectedColorInput2.value = selectedColor;
                        selectedVariantInput2.value = selectedVariant;

                        const found = variants.find(v => v.color === selectedColor && v.variant === selectedVariant);

                        if (found) {
                            currentStock = found.stock;
                            stockInfo.textContent = "Tồn kho: " + currentStock;
                            quantityInput.max = currentStock;
                        } else {
                            currentStock = 0;
                            stockInfo.textContent = "Tồn kho: --";
                            quantityInput.max = 1;
                        }

                        checkQuantity();
                    }

                    function checkQuantity() {
                        const qty = parseInt(quantityInput.value) || 1;
                        const disabled = qty > currentStock && currentStock !== 0;

                        if (disabled) {
                            addToCartBtn.disabled = true;
                            buyNowBtn.disabled = true;
                            addToCartBtn.style.opacity = "0.6";
                            buyNowBtn.style.opacity = "0.6";
                            addToCartBtn.style.cursor = "not-allowed";
                            buyNowBtn.style.cursor = "not-allowed";
                        } else {
                            addToCartBtn.disabled = false;
                            buyNowBtn.disabled = false;
                            addToCartBtn.style.opacity = "1";
                            buyNowBtn.style.opacity = "1";
                            addToCartBtn.style.cursor = "pointer";
                            buyNowBtn.style.cursor = "pointer";
                        }
                    }

                    // Check khi click
                    function validateSelection(e) {
                        const selectedColor = colorSelect.value;
                        const selectedVariant = variantSelect.value;

                        if (!selectedColor || !selectedVariant) {
                            e.preventDefault();
                            showToast("Vui lòng chọn màu sắc và phân loại sản phẩm");
                            return false;
                        }
                        
                        // Đảm bảo giá trị được set trước khi submit
                        selectedColorInput.value = selectedColor;
                        selectedVariantInput.value = selectedVariant;
                        selectedColorInput2.value = selectedColor;
                        selectedVariantInput2.value = selectedVariant;
                        
                        return true;
                    }

                    // Event listeners
                    colorSelect.addEventListener("change", updateStock);
                    variantSelect.addEventListener("change", updateStock);
                    quantityInput.addEventListener("input", checkQuantity);
                    document.getElementById('increase').addEventListener('click', () => {
                        quantityInput.value = parseInt(quantityInput.value) + 1;
                        checkQuantity();
                    });
                    document.getElementById('decrease').addEventListener('click', () => {
                        quantityInput.value = Math.max(1, parseInt(quantityInput.value) - 1);
                        checkQuantity();
                    });

                    // Validate khi click nút
                    addToCartBtn.addEventListener("click", function() {
                        document.getElementById("selectedQuantity").value = quantityInput.value;
                    });
                    buyNowBtn.addEventListener("click", function() {
                        document.getElementById("selectedQuantity").value = quantityInput.value;
                    });


                    updateStock(); // chạy lần đầu
                });
            </script>
        </div>
    </div>
    <!-- END: MAIN PRODUCT -->

    <!-- =========================================================================================================== -->

    <!-- START: PRODUCT DETAILS -->
    <div class="product-detail-info">

        <!-- Chi tiết sản phẩm -->
        <div class="detail-section">
            <h2 class="section-title1">CHI TIẾT SẢN PHẨM</h2>

            <!-- Breadcrumb -->
            <div class="breadcrumb" style="font-size:14px; color:#555; margin-bottom:20px; display:flex; align-items:center; gap:6px;">
                <!-- Trang chủ -->
                <a href="{{ url('/') }}" style="color:green; text-decoration:none;">Trang chủ</a>
                <i class="fas fa-angle-right"></i>

                @if($product->category)
                <!-- Category hiện tại -->
                <a href="{{ url('/category/' . $product->category->id) }}" style="color:green; text-decoration:none;">
                    {{ $product->category->name }}
                </a>
                <i class="fas fa-angle-right"></i>
                @endif

                <!-- Tên sản phẩm -->
                <span>{{ $product->name }}</span>
            </div>


            <!-- Bảng thông tin -->
            <div class="detail-table">
                <div class="row">
                    <div class="label">Thương hiệu</div>
                    <div class="value">SUNHOUSE</div>
                </div>
                <div class="row">
                    <div class="label">Xuất xứ</div>
                    <div class="value">Việt Nam</div>
                </div>
                <div class="row">
                    <div class="label">Chất liệu</div>
                    <div class="value">Inox phủ chống dính</div>
                </div>
                <div class="row">
                    <div class="label">Loại chảo</div>
                    <div class="value">Chảo chiên, xào</div>
                </div>
                <div class="row">
                    <div class="label">Gửi từ</div>
                    <div class="value">Hà Nội</div>
                </div>
            </div>
        </div>

        <!-- Mô tả sản phẩm -->
        <div class="detail-section">
            <h2 class="section-title2">MÔ TẢ SẢN PHẨM</h2>
            <p class="description">
                Chảo Inox Impact Sunhouse ECO IN20M5
            </p>
            <ul class="desc-list">
                <li>Đáy từ công nghệ Impact bonding</li>
                <li>Chống dính vân đá an toàn</li>
                <li>Phù hợp với mọi loại bếp</li>
            </ul>
        </div>

    </div>

    <!-- END: PRODUCT DETAILS -->

    <!-- =========================================================================================================== -->

    <!-- START: PRODUCT REVIEWS -->
    <div class="product-reviews">
        <h2 class="section-title">ĐÁNH GIÁ SẢN PHẨM</h2>

        <!-- Form viết đánh giá -->
        <div class="review-form">
            <h3>Viết đánh giá của bạn</h3>
            <form action="{{ route('reviews.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Chọn sao -->
                <div class="star-rating" id="starRating">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                </div>
                <input type="hidden" name="rating" id="rating" required>
                
                <!-- Bình luận -->
                <textarea name="comment" placeholder="Chia sẻ nhận xét về sản phẩm..."></textarea>
                
                <!-- Upload + nút gửi trên cùng 1 dòng -->
                <div class="review-actions">
                    <div class="media-slots">
                        <!-- 5 ô ảnh -->
                        <label class="media-slot">
                            <input type="file" accept="image/*" hidden>
                            <i class="fal fa-image"></i>
                        </label>
                        <label class="media-slot">
                            <input type="file" accept="image/*" hidden>
                            <i class="fal fa-image"></i>
                        </label>
                        <label class="media-slot">
                            <input type="file" accept="image/*" hidden>
                            <i class="fal fa-image"></i>
                        </label>
                        <label class="media-slot">
                            <input type="file" accept="image/*" hidden>
                            <i class="fal fa-image"></i>
                        </label>
                        <label class="media-slot">
                            <input type="file" accept="image/*" hidden>
                            <i class="fal fa-image"></i>
                        </label>

                        <!-- 1 ô video -->
                        <label class="media-slot">
                            <input type="file" accept="video/*" hidden>
                            <i class="fal fa-video"></i>
                        </label>

                    </div>

                    <button type="submit" class="submit-btn">Gửi đánh giá</button>
                </div>

                <script>
                    document.querySelectorAll(".media-slot input").forEach(input => {
                    input.addEventListener("change", function () {
                        const slot = this.parentElement;
                        slot.innerHTML = ""; // xóa icon cũ
                        if (this.files && this.files[0]) {
                            const file = this.files[0];
                            const url = URL.createObjectURL(file);
                            let element;

                            if (file.type.startsWith("image/")) {
                                element = document.createElement("img");
                            } else if (file.type.startsWith("video/")) {
                                element = document.createElement("video");
                                element.controls = true;
                            }

                            if (element) {
                                element.src = url;
                                slot.appendChild(element);
                            }
                        }
                    });
                });

                </script>

            </form>
        </div>

        <script>
        document.addEventListener("DOMContentLoaded", function () {
            const stars = document.querySelectorAll("#starRating .star");
            const ratingInput = document.getElementById("rating");

            stars.forEach(star => {
                // Hover effect
                star.addEventListener("mouseenter", () => {
                    let value = star.getAttribute("data-value");
                    stars.forEach(s => {
                        s.classList.remove("hover-main", "hover-sub");
                        if (s.getAttribute("data-value") < value) {
                            s.classList.add("hover-sub"); // vàng nhạt
                        } else if (s.getAttribute("data-value") == value) {
                            s.classList.add("hover-main"); // vàng đậm
                        }
                    });
                });

                // Reset hover khi rời chuột
                star.addEventListener("mouseleave", () => {
                    stars.forEach(s => s.classList.remove("hover-main", "hover-sub"));
                });

                // Click chọn sao
                star.addEventListener("click", () => {
                    let value = star.getAttribute("data-value");
                    ratingInput.value = value;

                    stars.forEach(s => {
                        if (s.getAttribute("data-value") <= value) {
                            s.classList.add("active");
                        } else {
                            s.classList.remove("active");
                        }
                    });
                });
            });
        });

        </script>

        <!-- Tổng quan rating -->
        <div class="review-summary">
            <div class="rating-score">
                <div class="score">4.5<span> trên 5</span></div>
                <div class="stars">★★★★☆</div>
                <div class="total-reviews">(2 đánh giá)</div>
            </div>
            <div class="rating-filters">
                <button class="active">Tất Cả (2)</button>
                <button>5 Sao (1)</button>
                <button>4 Sao (1)</button>
                <button>3 Sao (0)</button>
                <button>2 Sao (0)</button>
                <button>1 Sao (0)</button>
                <button>Có Bình Luận (2)</button>
                <button>Có Hình Ảnh / Video (2)</button>
            </div>
        </div>

        <!-- Đánh giá 1 -->
        <div class="review-item" style="margin-bottom: 20px;">
            <div class="user-info" style="width: 200px;">
                <img src="{{ asset('images/avt-common.png') }}" alt="User" class="avatar">
                <div class="user-meta">
                    <div class="username">Anh Tuấn</div>
                    <div class="stars">★★★★★</div>
                    <div class="review-time">
                        2025-05-12 10:15 | Phân loại hàng: Áo phông Basic Jack Lane - Màu Be - Size L
                    </div>
                </div>
            </div>

            <div class="review-content">
                <p>
                    Áo mặc thoải mái, chất vải mềm và thấm hút mồ hôi tốt. 
                    Màu be nhìn nhã nhặn, dễ phối với nhiều kiểu quần. 
                    Mình cao 1m70, nặng 65kg mặc size L vừa vặn. 
                    Rất hài lòng, sẽ mua thêm màu khác.
                </p>
                <div class="review-media">
                    <img src="{{ asset('images/20240506_ENtOCScc5g.jpeg') }}" alt="Áo màu be 1" width="120">
                    <img src="{{ asset('images/20240506_ENtOCScc5g.jpeg') }}" alt="Áo màu be 2" width="120">
                </div>
            </div>
        </div>

        <!-- Đánh giá 2 -->
        <div class="review-item" style="margin-top: 20px;">
            <div class="user-info" style="width: 200px;">
                <img src="{{ asset('images/avt-common.png') }}" alt="User" class="avatar">
                <div class="user-meta">
                    <div class="username">Minh Hoàng</div>
                    <div class="stars">★★★★☆</div>
                    <div class="review-time">
                        2025-05-18 14:42 | Phân loại hàng: Áo phông Basic Jack Lane - Màu Đen - Size XL
                    </div>
                </div>
            </div>

            <div class="review-content">
                <p>
                    Áo đen basic đơn giản nhưng đẹp, vải dày vừa phải, không bị bai sau khi giặt. 
                    Mặc đi làm cũng ổn, đi chơi cũng thoải mái. 
                    Chỉ tiếc giao hàng hơi lâu nên mình để 4 sao.
                </p>
                <div class="review-media">
                    <img src="{{ asset('images/20240506_Q5dIVKQ3Dx.jpeg') }}" alt="Áo màu đen 1" width="120">
                    <img src="{{ asset('images/20240506_Q5dIVKQ3Dx.jpeg') }}" alt="Áo màu đen 2" width="120">
                    <img src="{{ asset('images/20240506_Q5dIVKQ3Dx.jpeg') }}" alt="Áo màu đen 3" width="120">
                </div>
            </div>
        </div>

    </div>
    <!-- END: PRODUCT REVIEWS -->

    <!-- =========================================================================================================== -->

    <!-- START: RELATED PRODUCT-->
    <div class="related-products">
        <div class="section-header">
            <h2 class="section-title">Các sản phẩm khác của Shop</h2>
            <a href="#" class="view-all">Xem tất cả</a>
        </div>
        <div class="product-list">
            @for($i=1; $i<=5; $i++)
                <div class="product-card">
                <img src="{{ asset('images/cf4.jpg') }}" alt="Đồng hồ" class="card-image">
                <div class="product-info">
                    <div class="product-title">Sản phẩm {{ $i }} <span class="rating">4.7 ★</span></div>
                    <div class="product-price">
                        <span class="sale-price">₫200,000</span>
                        <span class="old-price">₫400,000</span>
                        <span class="discount">50% off</span>
                    </div>
                    <div class="product-benefit">Free shipping</div>
                </div>
                <button class="favorite-btn"><i class="fal fa-heart"></i></button>
        </div>
        @endfor
    </div>
</div>
<!-- END: RELATED PRODUCT -->

<!-- =========================================================================================================== -->

<!-- START: SUGGESTED PRODUCT -->
<div class="suggested-products">
    <div class="section-header">
        <h2 class="section-title">Có thể bạn cũng thích</h2>
    </div>
    <div class="product-list">
        @for($i=6; $i<=10; $i++)
            <div class="product-card">
            <img src="{{ asset('images/cf4.jpg') }}" alt="Đồng hồ" class="card-image">
            <div class="product-info">
                <div class="product-title">Sản phẩm {{ $i }} <span class="rating">4.8 ★</span></div>
                <div class="product-price">
                    <span class="sale-price">₫150,000</span>
                    <span class="old-price">₫300,000</span>
                    <span class="discount">50% off</span>
                </div>
                <div class="product-benefit">Free shipping</div>
            </div>
            <button class="favorite-btn"><i class="fal fa-heart"></i></button>
    </div>
    @endfor
</div>
</div>
<!-- END: SUGGESTED PRODUCT -->

<!-- =========================================================================================================== -->
</div>



@endsection