@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
@section('content')
<div class="section-container product">
    <h2 class="section-title">Danh sách sản phẩm</h2>

    {{-- Nút Thêm sản phẩm --}}
    @auth
    @if(auth()->user()->role === 'admin')
    <form action="{{ route('admin.products.create') }}" method="GET" style="display:inline">
        <button class="btn btn-add" onclick="window.location='{{ route('admin.products.create') }}'">
            + Thêm sản phẩm
        </button>
    </form>
    @endif
    @endauth

    {{-- Bộ lọc tự động --}}
    <div class="filter-container" style="margin-top: 36px;">
        {{-- Danh mục --}}
        <div class="filter-item">
            <label for="filterCategory">Danh mục</label>
            <select id="filterCategory">
                <option value="">Tất cả</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tồn kho --}}
        <div class="filter-item">
            <label for="filterStock">Tồn kho</label>
            <select id="filterStock">
                <option value="">Tất cả</option>
                <option value="0">Hết hàng</option>
                <option value="1">Còn hàng</option>
            </select>
        </div>

        {{-- Tìm kiếm --}}
        <div class="filter-item search-item">
            <label for="filterSearch">Tìm kiếm</label>
            <input type="text" id="filterSearch" placeholder="Tên sản phẩm...">
        </div>
    </div>

    <table class="table table-bordered product">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products->where('is_active', 1) as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td style="max-width:400px; white-space:normal; word-wrap:break-word;">
                    {{ $p->name }}
                </td>

                <td>{{ $p->category->name ?? 'Không có' }}</td>
                <td>{{ number_format($p->price, 0, ',', '.') }}₫</td>
                <td>{{ $p->total_stock ?? 0 }}</td>

                <td>
                    @if ($p->image)
                    <img src="{{ asset($p->image) }}" alt="{{ $p->name }}"
                        style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #ddd;">
                    @else
                    <span>Chưa có ảnh</span>
                    @endif
                </td>
                <td class="action-buttons">
                    <button class="btn btn-info btn-sm" onclick="window.location='{{ route('admin.products.show', $p) }}'">Xem</button>
                    @auth
                    @if(auth()->user()->role === 'admin')
                    <button class="btn btn-warning btn-edit btn-sm" onclick="window.location='{{ route('admin.products.edit', $p) }}'">Sửa</button>
                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</button>
                    </form>
                    @endif
                    @endauth
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Phân trang tùy chỉnh --}}
    @if ($products->lastPage() > 1)
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{-- Nút trước --}}
            @if ($products->onFirstPage())
            <li class="page-item disabled"><span class="page-link">&lt;</span></li>
            @else
            <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">&lt;</a></li>
            @endif

            {{-- Trang động tối đa 4 --}}
            @php
            $total = $products->lastPage();
            $current = $products->currentPage();
            $start = max(1, min($current, $total - 3));
            $pages = range($start, min($start + 3, $total));
            @endphp

            @foreach ($pages as $page)
            @if ($page == $current)
            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
            @else
            <li class="page-item"><a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a></li>
            @endif
            @endforeach

            {{-- Nút tiếp --}}
            @if ($products->hasMorePages())
            <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">&gt;</a></li>
            @else
            <li class="page-item disabled"><span class="page-link">&gt;</span></li>
            @endif
        </ul>
    </nav>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = Array.from(document.querySelectorAll('.table tbody tr'));
            const categoryFilter = document.getElementById('filterCategory');
            const stockFilter = document.getElementById('filterStock');
            const searchInput = document.getElementById('filterSearch');
            const paginationContainer = document.getElementById('pagination');
            const rowsPerPage = 10;
            let currentPage = 1;
            let filteredRows = rows;

            function filterRows() {
                const category = categoryFilter.value;
                const stock = stockFilter.value;
                const search = searchInput.value.toLowerCase();

                filteredRows = rows.filter(row => {
                    const rowCategory = row.dataset.category;
                    const rowStock = row.dataset.stock;
                    const rowText = row.textContent.toLowerCase();

                    let pass = true;
                    if (category !== "" && rowCategory !== category) pass = false;
                    if (stock !== "" && rowStock !== stock) pass = false;
                    if (search !== "" && !rowText.includes(search)) pass = false;

                    return pass;
                });

                currentPage = 1;
                renderPagination();
            }

            function renderPagination() {
                rows.forEach(r => r.style.display = 'none');

                const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;
                filteredRows.slice(start, end).forEach(r => r.style.display = '');

                paginationContainer.innerHTML = '';
                if (totalPages <= 1) return;

                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement('button');
                    btn.innerText = i;
                    btn.classList.add('page-btn');
                    if (i === currentPage) btn.classList.add('active');
                    btn.addEventListener('click', () => {
                        currentPage = i;
                        renderPagination();
                    });
                    paginationContainer.appendChild(btn);
                }
            }

            [categoryFilter, stockFilter].forEach(el => el.addEventListener('change', filterRows));
            searchInput.addEventListener('input', filterRows);

            filterRows(); // lần đầu
        });
    </script>
</div>
@endsection