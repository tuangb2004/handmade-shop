<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'hMADE')</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="icon" href="{{ asset('images/logoWeb.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-Z1z4vIuI0mjvAB56XXqChy+rG703T+14zk6a7F+4xyR/2zNL4UkZ2uMTxBpY+Wh1"
        crossorigin="anonymous">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (có Popper bên trong, bắt buộc cho dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-uO3SXqBjO0uIS4pF8xV0oA1jZW3DSpBoT9FvTgPVoOt5mCHyqlxPcLULluJtN4Rwu8qXfJzHgXCh/5IgvP8Fjw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
    <link rel="icon" href="{{ asset('images/logoWeb.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">

    @stack('styles')
</head>

<body>
    {{-- Navbar --}}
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

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Chặn form thêm vào giỏ và gửi AJAX
                        document.querySelectorAll('.add-to-cart-form').forEach(form => {
                            form.addEventListener('submit', function(e) {
                                e.preventDefault();

                                let url = this.action;
                                let formData = new FormData(this);

                                fetch(url, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        body: formData
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.success) {
                                            // cập nhật số giỏ hàng
                                            document.querySelector('.cart-count').textContent = data.cartCount;

                                            // hiệu ứng số nhảy
                                            let countEl = document.querySelector('.cart-count');
                                            countEl.classList.add('animate-bump');
                                            setTimeout(() => countEl.classList.remove('animate-bump'), 300);
                                        } else if (data.redirect) {
                                            window.location.href = data.redirect;
                                        }
                                    });
                            });
                        });
                    });
                </script>
                <style>
                    /* Hiệu ứng số nhảy */
                    .cart-count.animate-bump {
                        transform: scale(1.3);
                        transition: transform 0.3s ease;
                    }

                    /* Style cho select box bắt buộc */
                    select:required:invalid {
                        color: #6c757d;
                    }

                    select:required:invalid option[value=""] {
                        color: #6c757d;
                    }

                    select:required:invalid option:not([value=""]) {
                        color: #000;
                    }
                </style>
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

    {{-- Nội dung --}}
    <div class="container py-4">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="footer" style="width:1200px; margin:12px auto; padding: 4px; border-radius:12px; margin-top: -16px;">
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

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-XUZDqKHgRuGgE58dXc9RtUg+KXG9Cvy1ZulZZ6KM99ZoNkJgkHyk0zVp0+93tr9U"
        crossorigin="anonymous"></script>

    @stack('scripts')
</body>

</html>