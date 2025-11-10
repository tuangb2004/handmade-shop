<head>
    <link rel="stylesheet" href="{{ asset('css/userpage.css') }}">
</head>
<ul class="sidebar-menu">
    <li>
        <a href="{{ route('user.page') }}">
            <i class="fal fa-user"></i>
            <span>Tài Khoản</span>
        </a>
    </li>
    <li>
        <a href="{{ route('user.orders.index') }}">
            <i class="fal fa-file-invoice"></i>
            <span>Đơn Hàng</span>
        </a>
    </li>
    <li>
        <a href="{{ route('user.favourites') }}"><i class="fal fa-heart"></i><span>Yêu Thích</span></a>
    </li>
    <li>
        <a href="#"><i class="fal fa-bell"></i><span>Thông Báo</span></a>
    </li>
    <li>
        <a href="#"><i class="fal fa-history"></i><span>Lịch Sử</span></a>
    </li>
    <li>
        <a href="#"><i class="fal fa-gift"></i><span>Khuyến Mãi</span></a>
    </li>
    <li>
        <a href="#"><i class="fal fa-gear"></i><span>Cài Đặt</span></a>
    </li>
    <li>
        <a href="#"><i class="fal fa-question-circle"></i><span>Hỗ Trợ</span></a>
    </li>
    <li>
        <form method="POST" action="{{ route('user.page') }}">
            @csrf
            <a href="javascript:void(0);" onclick="this.closest('form').submit();" class="logout-link">
                <i class="fal fa-sign-out"></i>
                <span>Đăng Xuất</span>
            </a>
        </form>
    </li>
</ul>

<script>
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    const currentPath = window.location.pathname;

    sidebarLinks.forEach(link => {
        const href = link.getAttribute('href');

        // Bỏ qua các link nội bộ, không có đường dẫn thực
        if (!href || href === '#' || href.startsWith('javascript')) return;

        const linkPath = new URL(link.href, window.location.origin).pathname;

        if (linkPath === currentPath) {
            link.classList.add('active');
        }
    });
</script>