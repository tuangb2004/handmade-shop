<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mua sắm trực tuyến với các sản phẩm chất lượng, giá tốt. Tìm kiếm dễ dàng, giao hàng nhanh chóng.">
    <meta name="keywords" content="mua sắm trực tuyến, sản phẩm giá rẻ, thương mại điện tử, Việt Nam">
    <meta name="author" content="Trang Mua Sắm">
    <meta name="robots" content="index, follow">
    <title>hMADE</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
    <link rel="icon" href="{{ asset('images/logoWeb.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo -->
            <div class="navbar-brand">
                <a href="{{ route('welcome') }}">
                    <!-- <img src="../images/logoWeb.png" alt="Logo"> -->
                    hMADE
                </a>
            </div>

            <!-- Categories Menu -->
            <div class="categories-menu">
                <button class="categories-btn" id="categoriesToggle">
                    Danh mục
                </button>

                <div class="triangle"></div>
                <div class="categories-dropdown" id="categoriesDropdown">
                    <ul>
                        <li><a href="{{ route('products.category', 'phu-kien') }}">Phụ kiện</a></li>
                        <li><a href="{{ route('products.category', 'nghe-thuat') }}">Nghệ thuật</a></li>
                        <li><a href="{{ route('products.category', 'em-be') }}">Em bé</a></li>
                        <li><a href="{{ route('products.category', 'tui-vi') }}">Túi ví</a></li>
                        <li><a href="{{ route('products.category', 'lam-dep') }}">Làm đẹp</a></li>
                        <li><a href="{{ route('products.category', 'sach-phim') }}">Sách & Phim</a></li>
                        <li><a href="{{ route('products.category', 'quan-ao') }}">Quần áo</a></li>
                        <li><a href="{{ route('products.category', 'do-thu-cong') }}">Đồ thủ công</a></li>
                        <li><a href="{{ route('products.category', 'dien-tu') }}">Điện tử</a></li>
                        <li><a href="{{ route('products.category', 'qua-tang') }}">Quà tặng</a></li>
                        <li><a href="{{ route('products.category', 'nha-cua') }}">Nhà cửa</a></li>
                        <li><a href="{{ route('products.category', 'trang-suc') }}">Trang sức</a></li>
                        <li><a href="{{ route('products.category', 'thu-cung') }}">Thú cưng</a></li>
                        <li><a href="{{ route('products.category', 'giay-dep') }}">Giày dép</a></li>
                        <li><a href="{{ route('products.category', 'do-choi') }}">Đồ chơi</a></li>
                        <li><a href="{{ route('products.category', 'cuoi-hoi') }}">Cưới hỏi</a></li>
                    </ul>
                </div>

            </div>

            <script>
                const btn = document.getElementById("categoriesToggle");
                const dropdown = document.getElementById("categoriesDropdown");
                const triangle = document.querySelector(".triangle");

                // Toggle dropdown và tam giác khi click nút
                btn.addEventListener("click", function(e) {
                    e.stopPropagation(); // ngăn click lan ra document
                    const isVisible = dropdown.style.display === "block";
                    dropdown.style.display = isVisible ? "none" : "block";
                    triangle.style.display = isVisible ? "none" : "block";
                });

                // Click ngoài dropdown thì đóng
                document.addEventListener("click", function(e) {
                    if (!btn.contains(e.target) && !dropdown.contains(e.target) && !triangle.contains(e.target)) {
                        dropdown.style.display = "none";
                        triangle.style.display = "none";
                    }
                });
            </script>

            <!-- Search Bar -->
            <div class="search-container">
                <form class="search-form" role="search" action="{{ route('products.search') }}" method="GET">
                    <input class="search-input" type="search" name="q" placeholder="Tìm kiếm" value="{{ request('q') }}">
                    <button class="search-btn" type="submit">
                        <i class="fal fa-search"></i>
                    </button>
                </form>
            </div>


            <!-- Navigation Links -->
            <div class="nav-links">
                @guest
                    <a href="{{ route('auth.showRegister') }}" class="auth-link">Đăng ký</a>
                    <span class="separator">|</span>
                    <a href="{{ route('auth.showLogin') }}" class="auth-link">Đăng nhập</a>
                @else
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ url('/admin') }}" class="auth-link">
                            {{ auth()->user()->name }}
                        </a>
                    @else
                        <a href="{{ url('/userpage') }}" class="auth-link">
                            {{ auth()->user()->name }}
                        </a>
                    @endif
                @endguest


                @php
                $favouriteCount = Auth::check()
                ? \App\Models\Favourite::where('user_id', Auth::id())->count()
                : 0;
                @endphp

                @auth
                <a href="{{ route('user.favourites') }}" class="nav-link" style="position: relative;">
                    <i class="fal fa-heart"></i>
                    @if($favouriteCount > 0)
                    <span id="favourite-count" style="position: absolute; top: 0px; right: 0px; background: #e74c3c; color: #fff; font-size: 10px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        {{ $favouriteCount }}
                    </span>
                    @endif
                </a>
                @endauth

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const favouriteCountEl = document.getElementById('favourite-count');

                        document.querySelectorAll('.like-btn').forEach(button => {
                            button.addEventListener('click', function() {
                                const heartIcon = this.querySelector('i.fal.fa-heart');

                                // Toggle class liked
                                heartIcon.classList.toggle('liked');

                                // Lấy số hiện tại
                                let count = parseInt(favouriteCountEl.textContent) || 0;

                                // Cộng/trừ số lượng chỉ trên giao diện
                                if (heartIcon.classList.contains('liked')) {
                                    count += 1;
                                } else {
                                    count -= 1;
                                    if (count < 0) count = 0;
                                }

                                // Cập nhật hiển thị
                                favouriteCountEl.textContent = count;
                            });
                        });
                    });
                </script>


                @php
                $cartCount = Auth::check()
                ? \App\Models\AddToCart::where('user_id', Auth::id())->sum('quantity')
                : 0;
                @endphp

                @auth
                <a href="{{ route('user.cart.index') }}" class="nav-link">
                    <i class="fal fa-shopping-cart"></i>
                    <span class="cart-count">{{ $cartCount }}</span>
                </a>
                @else
                <a href="{{ route('auth.showLogin', ['redirect' => 'cart']) }}" class="nav-link">
                    <i class="fal fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </a>
                @endauth


            </div>
        </div>
    </nav>

    <!-- Secondary Navigation -->
    <div class="secondary-nav">
        <div class="secondary-nav-container">
            <div class="nav-categories">
                <a href="#">Quà tặng</a>
                <a href="#">Trang trí</a>
                <a href="#">Thời trang</a>
                <a href="#">Yêu thích</a>
            </div>
        </div>
    </div>

    <div class="container my-5">

        <!-- START: BANNER -->
        <div class="banner">
            <!-- Slider trái -->
            <div class="banner-left">
                <div class="slider-container">
                    <div class="slide-horizontal" id="left-slider">
                        <div class="slide"><img src="images/banner-left1.jpg" alt="Ảnh 1"></div>
                        <div class="slide"><img src="images/banner-left2.jpg" alt="Ảnh 2"></div>
                        <div class="slide"><img src="images/banner-left3.jpg" alt="Ảnh 3"></div>
                    </div>

                    <!-- Nút điều hướng -->
                    <button class="nav-btn prev">&#10094;</button>
                    <button class="nav-btn next">&#10095;</button>

                    <!-- Dots -->
                    <div class="dots" id="dots"></div>
                </div>
            </div>

            <!-- Banner phải -->
            <div class="banner-right">
                <div class="banner-right-top">
                    <img src="images/banner-right1.jpg" alt="Ảnh phải trên">
                </div>
                <div class="banner-right-bottom">
                    <img src="images/banner-right2.jpg" alt="Ảnh phải dưới">
                </div>
            </div>

            <script>
                function initSlider(sliderId, dotsId, interval = 5000) {
                    const slider = document.getElementById(sliderId);
                    const slides = slider.querySelectorAll(".slide");
                    const dotsContainer = document.getElementById(dotsId);
                    let index = 0;
                    let timer;

                    // tạo dots
                    slides.forEach((_, i) => {
                        const dot = document.createElement("span");
                        if (i === 0) dot.classList.add("active");
                        dotsContainer.appendChild(dot);
                        dot.addEventListener("click", () => goToSlide(i));
                    });

                    const dots = dotsContainer.querySelectorAll("span");

                    function updateDots() {
                        dots.forEach((d, i) => d.classList.toggle("active", i === index));
                    }

                    function goToSlide(i) {
                        index = (i + slides.length) % slides.length;
                        slider.style.transform = `translateX(-${index * 100}%)`;
                        updateDots();
                    }

                    function nextSlide() {
                        goToSlide(index + 1);
                    }

                    function prevSlide() {
                        goToSlide(index - 1);
                    }

                    document.querySelector(".prev").addEventListener("click", prevSlide);
                    document.querySelector(".next").addEventListener("click", nextSlide);

                    function startAutoSlide() {
                        timer = setInterval(nextSlide, interval);
                    }

                    function stopAutoSlide() {
                        clearInterval(timer);
                    }

                    slider.parentElement.addEventListener("mouseenter", stopAutoSlide);
                    slider.parentElement.addEventListener("mouseleave", startAutoSlide);

                    startAutoSlide();
                }

                initSlider("left-slider", "dots", 5000);
            </script>
        </div>
        <!-- END: BANNER -->

        <!-- ================================================================================================= -->

        <!-- START: FEATURE -->
        <div class="container-feature">
            <h2 class="section-title">Khám phá các sở thích nổi bật</h2>

            <div class="interests-grid">
                @php
                $interests = [
                ['image' => 'images/cf1.jpg', 'title' => 'Giới Thiệu Vòng Tay', 'tags' => 'vong tay'],
                ['image' => 'images/cf2.jpg', 'title' => 'Quần áo', 'tags' => 'quan, quan ao'],
                ['image' => 'images/cf3.jpg', 'title' => 'Bình Trang Trí', 'tags' => 'lo hoa, tuong, binh, binh hoa'],
                ['image' => 'images/cf4.jpg', 'title' => 'Túi Ví', 'tags' => 'tui xach, tui vi'],
                ];
                @endphp

                @foreach($interests as $interest)
                <a href="{{ url('/s') . '?q=' . urlencode($interest['tags']) }}" class="interest-card">
                    <img src="{{ asset($interest['image']) }}" alt="{{ $interest['title'] }}" class="card-image">
                    <div class="card-content">
                        <h3 class="card-title">{{ $interest['title'] }}</h3>
                        <p class="card-description">Khám phá các sản phẩm liên quan</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        <!-- END: FEATURE -->

        <!-- ================================================================================================= -->

        <!-- START: TOP -->
        <div class="container-top">
            <h2 class="section-title">Khám phá những sản phẩm tốt nhất 2025</h2>
            <div class="cards-grid">
                @foreach($topCards as $card)
                <a href="{{ url('s?q='. urlencode($card['query'])) }}" class="card">
                    <img src="{{ asset($card['image'] ?? 'images/default.jpg') }}" alt="{{ $card['title'] }}" class="card-image">
                    <div class="card-content">
                        <h3 class="card-title">{{ $card['title'] }}</h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        <!-- END: TOP -->

        <!-- ================================================================================================= -->

        <!-- START: GIFT -->
        <div class="container-gift">
            <div class="gift-grid">
                <!-- Ô 1: header -->
                <div class="gift-header-box">
                    <h2 class="gift-title">Quà tặng đặc biệt cho các dịp ý nghĩa</h2>
                    <button class="get-inspired-btn">Tìm cảm hứng</button>
                </div>

                <!-- Ô 2,3,4: cards -->
                <div class="gift-card">
                    <img src="{{ asset('images/cf4.jpg') }}" alt="Đồng hồ" class="card-image">
                    <div class="card-overlay">
                        <h3 class="card-title">Giỏ kẹo cá nhân hóa</h3>
                    </div>
                </div>

                <div class="gift-card">
                    <img src="{{ asset('images/cf4.jpg') }}" alt="Đồng hồ" class="card-image">
                    <div class="card-overlay">
                        <h3 class="card-title">Gói quà chăm sóc Halloween</h3>
                    </div>
                </div>

                <div class="gift-card">
                    <img src="{{ asset('images/cf4.jpg') }}" alt="Đồng hồ" class="card-image">
                    <div class="card-overlay">
                        <h3 class="card-title">Ấm cà phê</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: GIFT -->

        <!-- ================================================================================================= -->

        <!-- START: RECOMMENT -->
        <div class="container-recomment">
            <div class="recomment-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px;">
                @foreach($sanPhams as $sp)
                <a href="{{ url($sp->slug) }}" class="recomment-card" style="display: block; height: 208px; overflow: hidden; position: relative; border: 1px solid #eee; border-radius: 8px; text-decoration: none; color: inherit;">
                    <img src="{{ asset($sp->image ?? 'images/default.jpg') }}" alt="{{ $sp->name }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">

                    <div class="card-price" style="position: absolute; bottom: 8px; left: 8px; background: rgba(255,255,255,0.8); padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 14px;">
                        {{ number_format($sp->price, 0, ',', '.') }}đ
                    </div>

                    <button class="like-btn" data-product-id="{{ $sp->id }}" style="position: absolute; top: 8px; right: 8px; background: white; border: none; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fal fa-heart {{ auth()->check() && auth()->user()->favourites->contains('product_id', $sp->id) ? 'liked' : '' }}"></i>
                    </button>
                </a>
                @endforeach
            </div>

            @auth
            <script>
                document.querySelectorAll('.like-btn').forEach(btn => {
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
                                    this.querySelector('i').classList.toggle('liked');
                                    alert(data.message);
                                }
                            })
                            .catch(err => console.error(err));
                    });
                });
            </script>
            @else
            <script>
                document.querySelectorAll('.like-btn').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        alert('Vui lòng đăng nhập để yêu thích sản phẩm!');
                        window.location.href = "{{ route('auth.showLogin') }}";
                    });
                });
            </script>
            @endauth
        </div>
        <!-- END: RECOMMENT -->

        <!-- ================================================================================================= -->

        <!-- START: CATEGORIES -->
        <div class="container-categories">
            <h2 class="section-title">Mua sắm các danh mục được yêu thích nhất của chúng tôi</h2>
            <div class="categories-grid">
                @foreach($categories as $category)
                <a href="{{ url('category/'.$category->slug) }}" class="category-card">
                    <img src="{{ asset($category->image) }}"
                        alt="{{ $category->name }}"
                        class="card-image">
                    <div class="category-name">{{ $category->name }}</div>
                </a>
                @endforeach
            </div>
        </div>
        <!-- END: CATEGORIES -->

        <!-- ================================================================================================= -->

        <!-- START: FLASH SALE -->
        <div class="container-flashsale">
            <!-- Header -->
            <div class="flashsale-header">
                <h2 class="section-title">Flash Sale</h2>
                <div class="header-right">
                    <div class="flashsale-timer">
                        <span>Hết hạn trong </span>
                        <span id="countdown">23:14:11</span>
                    </div>
                    <div class="carousel-buttons">
                        <button class="carousel-btn prev">&lt;</button>
                        <button class="carousel-btn next">&gt;</button>
                    </div>
                </div>
            </div>

            <!-- Carousel -->
            <div class="flashsale-carousel">
                <div class="carousel-track-container">
                    <div class="carousel-track">
                        @foreach ($tabs as $tab)
                        <div class="carousel-tab">
                            @foreach ($tab as $product)
                            <a href="{{ url($product->slug) }}" class="product-card">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="card-image">
                                <div class="product-info">
                                    <div class="product-title">
                                        {{ $product->name }}
                                        <span class="rating">{{ number_format($product->rating ?? 0, 1) }} ★</span>
                                    </div>

                                    <div class="product-price">
                                        <span class="sale-price">₫{{ number_format($product->sale_price) }}</span>
                                        <span class="old-price">₫{{ number_format($product->price) }}</span>
                                        <span class="discount">
                                            {{ round(($product->price - $product->sale_price)/$product->price*100) }}% off
                                        </span>
                                    </div>
                                    <div class="product-benefit">{{ $product->benefit ?? '-' }}</div>
                                    <button class="favorite-btn"><i class="fal fa-heart"></i></button>
                                </div>
                            </a>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <script>
                // Đồng hồ đếm ngược
                function startCountdown() {
                    const countdown = document.getElementById('countdown');

                    function updateCountdown() {
                        const now = new Date();
                        const endOfDay = new Date();
                        endOfDay.setHours(23, 59, 59, 999);
                        let diff = endOfDay - now;
                        if (diff < 0) diff = 0;
                        const hours = Math.floor(diff / 1000 / 3600);
                        const minutes = Math.floor(diff / 1000 / 60) % 60;
                        const seconds = Math.floor(diff / 1000) % 60;
                        countdown.textContent =
                            `${String(hours).padStart(2,'0')}:${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}`;
                    }
                    updateCountdown();
                    setInterval(updateCountdown, 1000);
                }
                startCountdown();

                // Carousel logic
                const track = document.querySelector('.carousel-track');
                const tabs = Array.from(track.children);
                const prevBtn = document.querySelector('.carousel-btn.prev');
                const nextBtn = document.querySelector('.carousel-btn.next');
                let currentIndex = 0;

                function updateCarousel() {
                    track.style.transform = `translateX(-${currentIndex * 100}%)`;
                }

                prevBtn.addEventListener('click', () => {
                    if (currentIndex > 0) currentIndex--;
                    updateCarousel();
                });

                nextBtn.addEventListener('click', () => {
                    if (currentIndex < tabs.length - 1) currentIndex++;
                    updateCarousel();
                });
            </script>
        </div>
        <!-- END: FLASH SALE -->

        <!-- ================================================================================================= -->

        <!-- START: CUSTOM -->
        <div class="container-custom">
            <h2 class="section-title">Sáng tạo sản phẩm của bạn</h2>

            <div class="container-custom-layout">
                <!-- Sidebar trái: chọn sản phẩm -->
                <div class="container-custom-products">
                    <h4>Chọn sản phẩm</h4>
                    <div class="container-custom-product" onclick="selectProduct('custom-ao.jpg')">
                        <img src="{{ asset('images/custom-ao.jpg') }}" alt="Áo" class="thumb">
                    </div>
                    <div class="container-custom-product" onclick="selectProduct('custom-tui.jpg')">
                        <img src="{{ asset('images/custom-tui.jpg') }}" alt="Túi" class="thumb">
                    </div>
                    <div class="container-custom-product" onclick="selectProduct('custom-coc.jpg')">
                        <img src="{{ asset('images/custom-coc.jpg') }}" alt="Cốc" class="thumb">
                    </div>
                </div>

                <!-- Giữa: Preview -->
                <div class="container-custom-preview" id="design-area">
                    <img src="{{ asset('images/custom-ao.jpg') }}" alt="Sản phẩm" id="product-base" class="design-base">
                </div>

                <!-- Phải: Bảng custom -->
                <div class="container-custom-tools">
                    <h3>Tùy chỉnh</h3>

                    <!-- Text -->
                    <button onclick="addText()">+ Thêm chữ</button>
                    <label>Kích thước chữ:</label>
                    <input type="range" id="text-size" min="12" max="48" value="22">
                    <label>Màu chữ:</label>
                    <input type="color" id="text-color" value="#000000">

                    <!-- Sticker -->
                    <label>Chọn sticker:</label>
                    <div class="container-custom-sticker-list">
                        <img src="{{ asset('images/sticker1.png') }}" onclick="addSticker('sticker1.png')" class="sticker-thumb">
                        <img src="{{ asset('images/sticker2.png') }}" onclick="addSticker('sticker2.png')" class="sticker-thumb">
                        <img src="{{ asset('images/sticker3.png') }}" onclick="addSticker('sticker3.png')" class="sticker-thumb">
                    </div>
                    <label>Kích thước icon:</label>
                    <input type="range" id="sticker-size" min="30" max="150" value="80">

                    <!-- Xoay -->
                    <label>Xoay:</label>
                    <input type="range" id="rotate-control" min="0" max="360" value="0">

                    <!-- Nút hành động -->
                    <div class="custom-actions">
                        <button id="reset-btn" class="btn-primary">Làm lại</button>
                        <button class="btn-primary">🛒 Thêm vào giỏ</button>
                    </div>
                </div>
            </div>
            <script>
                const designArea = document.getElementById("design-area");
                let activeEl = null;

                // ---- Chọn sản phẩm ----
                function selectProduct(img) {
                    document.getElementById("product-base").src = "{{ asset('images') }}/" + img;
                }

                // ---- Thêm chữ ----
                function addText() {
                    const div = document.createElement("div");
                    div.textContent = "Văn bản";
                    div.classList.add("draggable", "text-item");
                    div.contentEditable = true; // cho sửa trực tiếp
                    div.style.fontSize = document.getElementById("text-size").value + "px";
                    div.style.color = document.getElementById("text-color").value;

                    designArea.appendChild(div);
                    makeDraggable(div);
                    setActive(div);

                    // Click để chọn đối tượng
                    div.addEventListener("click", () => setActive(div));
                }

                // ---- Thêm sticker ----
                function addSticker(img) {
                    const sticker = document.createElement("img");
                    sticker.src = "{{ asset('images') }}/" + img;
                    sticker.classList.add("draggable", "sticker-item");
                    sticker.style.width = document.getElementById("sticker-size").value + "px";

                    designArea.appendChild(sticker);
                    makeDraggable(sticker);
                    setActive(sticker);

                    sticker.addEventListener("click", () => setActive(sticker));
                }

                // ---- Active element ----
                function setActive(el) {
                    document.querySelectorAll(".draggable").forEach(e => e.classList.remove("active"));
                    el.classList.add("active");
                    activeEl = el;
                    if (el.classList.contains("text-item")) {
                        document.getElementById("text-size").value = parseInt(window.getComputedStyle(el).fontSize);
                        document.getElementById("text-color").value = rgbToHex(window.getComputedStyle(el).color);
                    } else if (el.classList.contains("sticker-item")) {
                        document.getElementById("sticker-size").value = parseInt(el.style.width);
                    }
                }

                // ---- Làm lại ----
                document.getElementById("reset-btn").addEventListener("click", () => {
                    document.querySelectorAll(".text-item, .sticker-item").forEach(el => el.remove());
                });

                // ---- Chỉnh kích thước chữ ----
                document.getElementById("text-size").addEventListener("input", e => {
                    if (activeEl && activeEl.classList.contains("text-item")) {
                        activeEl.style.fontSize = e.target.value + "px";
                    }
                });

                // ---- Đổi màu chữ ----
                document.getElementById("text-color").addEventListener("input", e => {
                    if (activeEl && activeEl.classList.contains("text-item")) {
                        activeEl.style.color = e.target.value;
                    }
                });

                // ---- Chỉnh kích thước sticker ----
                document.getElementById("sticker-size").addEventListener("input", e => {
                    if (activeEl && activeEl.classList.contains("sticker-item")) {
                        activeEl.style.width = e.target.value + "px";
                    }
                });

                // ---- Xoay ----
                document.getElementById("rotate-control").addEventListener("input", e => {
                    if (activeEl) {
                        activeEl.style.transform = `translate(-50%, -50%) rotate(${e.target.value}deg)`;
                    }
                });

                // ---- Drag ----
                function makeDraggable(el) {
                    let offsetX, offsetY;

                    el.addEventListener("mousedown", function(e) {
                        e.preventDefault(); // tránh ảnh bị kéo
                        setActive(el);
                        const rectEl = el.getBoundingClientRect();
                        offsetX = e.clientX - rectEl.left;
                        offsetY = e.clientY - rectEl.top;

                        function mouseMoveHandler(e) {
                            e.preventDefault();
                            let rect = designArea.getBoundingClientRect();
                            let x = e.clientX - rect.left - offsetX;
                            let y = e.clientY - rect.top - offsetY;
                            el.style.left = x + "px";
                            el.style.top = y + "px";
                        }

                        function mouseUpHandler() {
                            document.removeEventListener("mousemove", mouseMoveHandler);
                            document.removeEventListener("mouseup", mouseUpHandler);
                        }

                        document.addEventListener("mousemove", mouseMoveHandler);
                        document.addEventListener("mouseup", mouseUpHandler);
                    });
                }


                // ---- Helper: RGB -> HEX ----
                function rgbToHex(rgb) {
                    const result = rgb.match(/\d+/g).map(Number);
                    return "#" + result.map(x => x.toString(16).padStart(2, "0")).join("");
                }
            </script>
        </div>
        <!-- END: CUSTOM -->

        <!-- ================================================================================================= -->

        <!-- START: PERSONALIZATION -->
        <div class="container-personalization">
            <!-- Hàng 1 -->
            <div class="row">
                <!-- Cột 1: Lựa chọn hàng đầu -->
                <div class="col col-text">
                    <div class="title-image">
                        <img src="{{ asset('images/best-decor.jpg') }}" alt="Đồng hồ" class="title-bg-img">
                        <h2 class="title-text">Lựa chọn hàng đầu</h2>
                    </div>
                </div>

                <!-- Cột 2: Personalization Shop -->
                <div class="col col-text">
                    <h2>Cửa hàng Cá nhân hóa</h2>
                    <p>Bạn muốn tạo dấu ấn riêng? Những người bán này chuyên về thêu, khắc, minh họa và nhiều hơn nữa.</p>
                    <a href="#" class="shop-btn">Mua những món đồ độc đáo này</a>
                </div>

                <!-- Cột 3 & 4: Sản phẩm -->
                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/dragon.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫500.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>

                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/capibara.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫750.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>
            </div>

            <!-- Hàng 2 -->
            <div class="row">
                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/cat.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫600.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>

                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/bird.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫820.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>

                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/home.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫430.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>

                <div class="col col-product">
                    <div class="product-card">
                        <div class="product-video-wrapper">
                            <video muted loop preload="auto">
                                <source src="{{ asset('videos/pizza.mp4') }}" type="video/mp4" loading="lazy">
                            </video>
                            <button class="play-btn"><i class="fal fa-play"></i></button>
                        </div>
                        <span class="price">₫980.000</span>
                        <span class="favorite"><i class="fal fa-heart"></i></span>
                    </div>
                </div>
            </div>
            <script>
                document.querySelectorAll('.container-personalization .product-card').forEach(card => {
                    const video = card.querySelector('video');
                    const playBtn = card.querySelector('.play-btn');
                    const price = card.querySelector('.price');
                    const favorite = card.querySelector('.favorite');

                    // Ẩn price và favorite ngay khi load
                    price.style.display = 'none';
                    favorite.style.display = 'none';

                    // Load xong: chạy và dừng ngay để hiện frame đầu tiên
                    video.addEventListener('loadeddata', () => {
                        video.play().then(() => {
                            video.pause();
                            video.currentTime = 0;
                        });
                    });

                    card.addEventListener('mouseenter', () => {
                        video.play();
                        playBtn.style.display = 'none';
                        price.style.display = 'block';
                        favorite.style.display = 'flex';
                    });

                    card.addEventListener('mouseleave', () => {
                        video.pause();
                        video.currentTime = 0;
                        playBtn.style.display = 'block';
                        price.style.display = 'none';
                        favorite.style.display = 'none';
                    });
                });
            </script>
        </div>
        <!-- END: PERSONALIZATION -->

        <!-- ================================================================================================= -->

        <!-- START: CHATBOT -->
        <div class="chatbot">
            <img src="images/iconChatbot.png" alt="Chatbot" class="chatbot-icon">
            <div class="chatbot-box">
                <div class="chatbot-header">
                    <div class="chatbot-header-left">
                        <img src="images/iconChatbot.png" alt="Bot">
                        <div class="chatbot-header-text">
                            <span>Trợ lý Handmade</span>
                            <span class="online">đang hoạt động</span>
                        </div>
                    </div>
                    <button class="chatbot-close">×</button>
                </div>
                <div class="chatbot-body">
                    <div class="messages" id="chatbot-messages">
                        <!-- Messages will be added here -->
                    </div>
                    <div class="chatbot-footer">
                        <input type="text" id="chatbot-input" placeholder="Nhập tin nhắn..." onkeypress="handleKeyPress(event)">
                        <button class="send-btn" id="chatbot-send" onclick="sendMessage()">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>

            <script>
                let isProcessing = false;
                let typingInterval = null;
                let chatHistory = [];

                // Laravel CSRF Token (sẽ được set từ Laravel)
                let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                // Lưu lịch sử hội thoại
                function addToChatHistory(role, message) {
                    chatHistory.push({
                        role,
                        message
                    });
                    if (chatHistory.length > 10) {
                        chatHistory.shift();
                    }
                }

                // Gọi API AI Python (cho tương tác chung)
                async function callLocalAIAPI(userInput) {
                    try {
                        const response = await fetch('http://localhost:5000/chat', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                message: userInput,
                                history: chatHistory
                            })
                        });

                        const data = await response.json();
                        return data.response;
                    } catch (error) {
                        console.error("Lỗi khi gọi API AI:", error);
                        return "Xin lỗi, tôi gặp sự cố khi xử lý yêu cầu của bạn.";
                    }
                }

                // Gọi API Laravel (cho tìm kiếm sản phẩm)
                async function searchProducts(query, filters = {}) {
                    try {
                        const params = new URLSearchParams({
                            q: query,
                            ...filters
                        });

                        const response = await fetch(`/api/products/search?${params}`, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        const data = await response.json();
                        return data;
                    } catch (error) {
                        console.error("Lỗi khi tìm kiếm sản phẩm:", error);
                        return {
                            products: [],
                            error: "Có lỗi xảy ra khi tìm kiếm sản phẩm"
                        };
                    }
                }

                // Lấy danh mục sản phẩm
                async function getCategories() {
                    try {
                        const response = await fetch('/api/categories', {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        const data = await response.json();
                        return data.categories || [];
                    } catch (error) {
                        console.error("Lỗi khi lấy danh mục:", error);
                        return [];
                    }
                }

                // Toggle chatbot
                document.addEventListener("DOMContentLoaded", function() {
                    const icon = document.querySelector(".chatbot-icon");
                    const box = document.querySelector(".chatbot-box");
                    const closeBtn = document.querySelector(".chatbot-close");
                    const messagesContainer = document.getElementById("chatbot-messages");

                    icon.addEventListener("click", () => {
                        box.classList.toggle("active");
                    });

                    closeBtn.addEventListener("click", () => {
                        box.classList.remove("active");
                    });

                    // Ngăn lan truyền sự kiện cuộn
                    messagesContainer.addEventListener("wheel", (e) => {
                        e.preventDefault();
                        messagesContainer.scrollTop += e.deltaY; // Cuộn nội dung khung chat
                    });

                    // Hiển thị tin nhắn chào mừng
                    showWelcomeMessage();
                });

                function showWelcomeMessage() {
                    const messagesContainer = document.getElementById("chatbot-messages");

                    const welcomeMsg = document.createElement("div");
                    welcomeMsg.classList.add("message", "bot-msg");
                    welcomeMsg.textContent = "Xin chào! 🎨 Tôi là trợ lý ảo của cửa hàng đồ handmade. Tôi có thể giúp bạn tìm kiếm sản phẩm, tư vấn về đơn hàng và trả lời các câu hỏi khác.";

                    messagesContainer.appendChild(welcomeMsg);

                    // Thêm câu hỏi gợi ý
                    const quickQuestions = document.createElement("div");
                    quickQuestions.classList.add("quick-questions");
                    quickQuestions.innerHTML = `
                        <h4>Bạn có thể hỏi:</h4>
                        <button class="quick-question-btn" onclick="sendMessage('Tìm trang sức handmade')">Tìm trang sức handmade</button>
                        <button class="quick-question-btn" onclick="sendMessage('Có túi xách dưới 500k không?')">Có túi xách dưới 500k không?</button>
                        <button class="quick-question-btn" onclick="sendMessage('Hướng dẫn đặt hàng')">Hướng dẫn đặt hàng</button>
                        <button class="quick-question-btn" onclick="sendMessage('Chính sách bảo hành')">Chính sách bảo hành</button>
                    `;

                    messagesContainer.appendChild(quickQuestions);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }

                async function sendMessage(message = null) {
                    if (isProcessing) return;

                    const inputField = document.getElementById("chatbot-input");
                    const messagesContainer = document.getElementById("chatbot-messages");

                    message = message || inputField.value.trim();

                    if (!message) return;

                    // Thêm tin nhắn người dùng
                    addToChatHistory("user", message);
                    appendMessage(message, "user-msg");
                    inputField.value = "";

                    isProcessing = true;
                    const sendBtn = document.getElementById("chatbot-send");
                    sendBtn.classList.add("loading"); // Thêm class loading
                    sendBtn.innerHTML = '<i class="fa-solid fa-spinner"></i>'; // Thay icon

                    // Hiển thị typing indicator
                    showTypingIndicator();

                    // Xử lý phản hồi
                    const botResponse = await getBotResponse(message);

                    // Ẩn typing indicator
                    hideTypingIndicator();

                    // Thêm phản hồi bot
                    addToChatHistory("bot", botResponse.text || botResponse);

                    if (botResponse.products) {
                        displayProducts(botResponse.products);
                    }

                    if (typeof botResponse === 'string') {
                        typeMessage(botResponse);
                    } else if (botResponse.text) {
                        typeMessage(botResponse.text);
                    }

                    isProcessing = false;
                    sendBtn.classList.remove("loading"); // Xóa class loading
                    sendBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i>'; // Khôi phục icon
                }

                async function getBotResponse(input) {
                    const lowerInput = input.toLowerCase().trim();

                    // Phân tích intent của người dùng
                    const productKeywords = ['tìm', 'có', 'sản phẩm', 'mua', 'bán', 'giá', 'túi', 'trang sức', 'vòng', 'dây chuyền', 'khuyên tai', 'vớ', 'nón', 'handmade'];
                    const priceKeywords = ['giá', 'tiền', 'đắt', 'rẻ', 'k', '000', 'triệu'];

                    const isProductQuery = productKeywords.some(keyword => lowerInput.includes(keyword));
                    const isPriceQuery = priceKeywords.some(keyword => lowerInput.includes(keyword));

                    if (isProductQuery || isPriceQuery) {
                        try {
                            // Tìm giá trong câu hỏi
                            const priceMatch = lowerInput.match(/(\d+)\s*(k|nghìn|000|triệu)/i);
                            let maxPrice = null;
                            if (priceMatch) {
                                const amount = parseInt(priceMatch[1]);
                                const unit = priceMatch[2].toLowerCase();
                                if (unit === 'k' || unit === 'nghìn' || unit === '000') {
                                    maxPrice = amount * 1000;
                                } else if (unit === 'triệu') {
                                    maxPrice = amount * 1000000;
                                }
                            }

                            // Tìm loại sản phẩm
                            let category = null;
                            if (lowerInput.includes('trang sức') || lowerInput.includes('jewelry')) category = 'trang-suc';
                            else if (lowerInput.includes('túi') || lowerInput.includes('bag')) category = 'tui-xach';
                            else if (lowerInput.includes('vớ') || lowerInput.includes('sock')) category = 'vo';
                            else if (lowerInput.includes('nón') || lowerInput.includes('hat')) category = 'non';

                            const filters = {};
                            if (maxPrice) filters.max_price = maxPrice;
                            if (category) filters.category = category;

                            const result = await searchProducts(input, filters);

                            if (result.products && result.products.length > 0) {
                                let responseText = `Tôi tìm thấy ${result.products.length} sản phẩm phù hợp với yêu cầu của bạn:`;
                                return {
                                    text: responseText,
                                    products: result.products
                                };
                            } else {
                                return "Rất tiếc, tôi không tìm thấy sản phẩm nào phù hợp với yêu cầu của bạn. Bạn có thể thử tìm kiếm với từ khóa khác không?";
                            }
                        } catch (error) {
                            console.error("Lỗi khi tìm kiếm:", error);
                            return "Xin lỗi, có lỗi xảy ra khi tìm kiếm sản phẩm. Vui lòng thử lại sau.";
                        }
                    }

                    // Nếu không phải câu hỏi về sản phẩm, gọi AI
                    try {
                        return await callLocalAIAPI(input);
                    } catch (error) {
                        console.error("Lỗi AI:", error);
                        return "Xin lỗi, tôi chưa hiểu rõ câu hỏi của bạn. Bạn có thể nói cụ thể hơn không?";
                    }
                }

                function appendMessage(text, className) {
                    const messagesContainer = document.getElementById("chatbot-messages");
                    const messageDiv = document.createElement("div");
                    messageDiv.classList.add("message", className);
                    messageDiv.textContent = text;
                    messagesContainer.appendChild(messageDiv);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }

                function typeMessage(message) {
                    const messagesContainer = document.getElementById("chatbot-messages");
                    const messageDiv = document.createElement("div");
                    messageDiv.classList.add("message", "bot-msg");
                    messagesContainer.appendChild(messageDiv);

                    let i = 0;
                    const typeInterval = setInterval(() => {
                        if (i < message.length) {
                            messageDiv.textContent += message[i];
                            i++;
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        } else {
                            clearInterval(typeInterval);
                        }
                    }, 30);
                }

                function displayProducts(products) {
                    const messagesContainer = document.getElementById("chatbot-messages");

                    products.slice(0, 3).forEach(product => {
                        const productDiv = document.createElement("div");
                        productDiv.classList.add("product-card");

                        const salePrice = product.sale_price ? parseFloat(product.sale_price) : null;
                        const regularPrice = parseFloat(product.price);

                        productDiv.innerHTML = `
            <h5>${product.name}</h5>
            <div class="price">
                ${salePrice ? formatPrice(salePrice) : formatPrice(regularPrice)}
                ${salePrice ? `<span class="original-price">${formatPrice(regularPrice)}</span>` : ''}
            </div>
            ${product.material ? `<p><strong>Chất liệu:</strong> ${product.material}</p>` : ''}
            ${product.rating > 0 ? `<p>⭐ ${product.rating}/5 (${product.rating_count || 0} đánh giá)</p>` : ''}
            <span class="category">${product.category_name || 'Handmade'}</span>
        `;

                        messagesContainer.appendChild(productDiv);
                    });

                    if (products.length > 3) {
                        const moreDiv = document.createElement("div");
                        moreDiv.classList.add("message", "bot-msg");
                        moreDiv.textContent = `Và còn ${products.length - 3} sản phẩm khác. Bạn có muốn xem thêm không?`;
                        messagesContainer.appendChild(moreDiv);
                    }

                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }

                function formatPrice(price) {
                    return new Intl.NumberFormat('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).format(price);
                }

                function showTypingIndicator() {
                    const messagesContainer = document.getElementById("chatbot-messages");
                    const typingDiv = document.createElement("div");
                    typingDiv.classList.add("typing-indicator");
                    typingDiv.id = "typing-indicator";
                    typingDiv.innerHTML = `
        <div class="typing-dot"></div>
        <div class="typing-dot"></div>
        <div class="typing-dot"></div>
    `;
                    messagesContainer.appendChild(typingDiv);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }

                function hideTypingIndicator() {
                    const typingIndicator = document.getElementById("typing-indicator");
                    if (typingIndicator) {
                        typingIndicator.remove();
                    }
                }

                function handleKeyPress(event) {
                    if (event.key === "Enter") {
                        sendMessage();
                    }
                }
            </script>
        </div>
        <!-- END: CHATBOT -->

        <!-- ================================================================================================= -->

        <!-- START: FOOTER -->
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-column">
                    <!-- Logo text hMADE -->
                    <a href="homeChonnha.php" class="footer-logo">hMADE</a>
                    <div class="footer-contact">
                        <a href="mailto:hotro@hmade.com.vn">hotro@hmade.com.vn</a>
                        <a href="tel:06868686868">068 6868 6868</a>
                        <a href="homeChonnha.php">hmade.com.vn</a>
                    </div>
                </div>

                <div class="footer-column">
                    <h4>Hỗ trợ</h4>
                    <ul>
                        <li><a href="#">Về chúng tôi</a></li>
                        <li><a href="#">Hỗ trợ khách hàng</a></li>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                        <li><a href="#">Góp ý báo lỗi</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Quy định</h4>
                    <ul>
                        <li><a href="#">Điều khoản dịch vụ</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Giải quyết khiếu nại</a></li>
                        <li><a href="#">Điều khoản thỏa thuận</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Đăng ký nhận tin</h4>
                    <p>Đăng ký để nhận các thông tin và ưu đãi mới nhất từ chúng tôi</p>
                    <form>
                        <input type="email" placeholder="Nhập email của bạn">
                        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                    <div class="footer-social">
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-google"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>Copyright © hmade.com.vn</p>
            </div>
        </footer>
        <!-- END: FOOTER -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>