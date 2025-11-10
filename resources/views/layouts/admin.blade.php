<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'hMADE')</title>
    <link rel="icon" href="{{ asset('images/logoWeb.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Z1z4vIuI0mjvAB56XXqChy+rG703T+14zk6a7F+4xyR/2zNL4UkZ2uMTxBpY+Wh1" crossorigin="anonymous">

    {{-- FontAwesome Light --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    @stack('styles')
</head>

<body>
    {{-- Navbar --}}
    <nav class="top-navbar">
        <div class="navbar-container">
            <div class="navbar-brand" onclick="window.location.href='http://127.0.0.1:8000/'" style="cursor: pointer;">
                <button class="mobile-toggle" onclick="toggleSidebar(); event.stopPropagation();">
                    <i class="fal fa-bars"></i>
                </button>
                <h3>hMADE</h3>
            </div>
            <div class="navbar-actions">
                <div class="navbar-user" onclick="toggleUserMenu()">
                    <div class="user-avatar">
                        A
                    </div>
                    <span>Admin</span>
                    <i class="fal fa-chevron-down ms-1"></i>
                </div>
                <form method="POST" action="{{ route('user.page') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fal fa-sign-out-alt me-1"></i>
                        Đăng xuất
                    </button>
                </form>

            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" data-page="dashboard">
                    <i class="fal fa-tachometer-alt sidebar-icon"></i>
                    <span>Bảng điều khiển</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ Request::routeIs('admin.orders.*') ? 'active' : '' }}" data-page="orders">
                    <i class="fal fa-shopping-cart sidebar-icon"></i>
                    <span>Đơn hàng</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ Request::routeIs('admin.products.*') ? 'active' : '' }}" data-page="products">
                    <i class="fal fa-box sidebar-icon"></i>
                    <span>Sản phẩm</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ Request::routeIs('admin.categories.*') ? 'active' : '' }}" data-page="categories">
                    <i class="fal fa-tags sidebar-icon"></i>
                    <span>Danh mục</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ Request::routeIs('admin.users.*') ? 'active' : '' }}" data-page="users">
                    <i class="fal fa-users sidebar-icon"></i>
                    <span>Người dùng</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.flashsale.index') }}" class="sidebar-link {{ Request::routeIs('admin.flashsale.*') ? 'active' : '' }}" data-page="flashsale">
                    <i class="fal fa-percent sidebar-icon"></i>
                    <span>Khuyến mãi</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}" data-page="reports">
                    <i class="fal fa-file-alt sidebar-icon"></i>
                    <span>Báo cáo</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('admin.charts.index') }}" class="sidebar-link {{ Request::routeIs('admin.charts.*') ? 'active' : '' }}" data-page="charts">
                    <i class="fal fa-chart-line sidebar-icon"></i>
                    <span>Biểu đồ</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="#" class="sidebar-link {{ Request::routeIs('admin.settings.*') ? 'active' : '' }}" data-page="settings">
                    <i class="fal fa-cog sidebar-icon"></i>
                    <span>Cài đặt</span>
                </a>
            </li>

        </ul>
    </aside>

    {{-- Nội dung --}}
    <main class="main-content" id="mainContent">
        <div class="content-area">
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle sidebar on mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Toggle user menu (placeholder)
        function toggleUserMenu() {
            console.log('User menu toggled');
        }

        // Handle logout
        function handleLogout() {
            if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
                console.log('Logging out...');
            }
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileToggle = document.querySelector('.mobile-toggle');

            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>

</html>