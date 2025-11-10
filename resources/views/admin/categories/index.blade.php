@extends('layouts.admin')

<head>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

@section('content')
<div class="section-container category">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">Danh sách danh mục</h2>

        {{-- Nút Thêm Danh mục --}}
        @auth
        @if(auth()->user()->role === 'admin')
        <form action="{{ route('admin.categories.create') }}" method="GET" style="display:inline">
            <button type="submit" class="btn btn-add">+ Thêm danh mục</button>
        </form>
        @endif
        @endauth
    </div>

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

        {{-- Tìm kiếm --}}
        <div class="filter-item search-item">
            <label for="filterSearch">Tìm kiếm</label>
            <input type="text" id="filterSearch" placeholder="Tên danh mục...">
        </div>
    </div>

    @if ($message = Session::get('success'))
    <div class="alert alert-success">{{ $message }}</div>
    @endif

    <table class="table table-bordered category">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories->where('is_active', 1) as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->name }}</td>
                <td class="action-buttons">
                    {{-- Show --}}
                    <form action="{{ route('admin.categories.show', $cat->id) }}" method="GET" style="display:inline">
                        <button type="submit" class="btn btn-info btn-sm">Xem</button>
                    </form>

                    {{-- Chỉ admin thấy Edit/Delete --}}
                    @auth
                    @if(auth()->user()->role === 'admin')
                    <form action="{{ route('admin.categories.edit', $cat->id) }}" method="GET" style="display:inline">
                        <button type="submit" class="btn btn-edit btn-sm">Sửa</button>
                    </form>

                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete btn-sm"
                            onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">Xóa</button>
                    </form>
                    @endif
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Phân trang --}}
    @if ($categories->lastPage() > 1)
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{-- Nút trước --}}
            @if ($categories->onFirstPage())
            <li class="page-item disabled"><span class="page-link">&lt;</span></li>
            @else
            <li class="page-item"><a class="page-link" href="{{ $categories->previousPageUrl() }}">&lt;</a></li>
            @endif

            {{-- Trang động tối đa 4 --}}
            @php
            $total = $categories->lastPage();
            $current = $categories->currentPage();
            $start = max(1, min($current, $total - 3));
            $pages = range($start, min($start + 3, $total));
            @endphp

            @foreach ($pages as $page)
            @if ($page == $current)
            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
            @else
            <li class="page-item"><a class="page-link" href="{{ $categories->url($page) }}">{{ $page }}</a></li>
            @endif
            @endforeach

            {{-- Nút tiếp --}}
            @if ($categories->hasMorePages())
            <li class="page-item"><a class="page-link" href="{{ $categories->nextPageUrl() }}">&gt;</a></li>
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
            const searchInput = document.getElementById('filterSearch');
            const paginationContainer = document.getElementById('pagination');
            const rowsPerPage = 10;
            let currentPage = 1;
            let filteredRows = rows;

            function filterRows() {
                const category = categoryFilter.value;
                const search = searchInput.value.toLowerCase();

                filteredRows = rows.filter(row => {
                    const rowCategory = row.dataset.category;
                    const rowText = row.textContent.toLowerCase();

                    let pass = true;
                    if (category !== "" && rowCategory !== category) pass = false;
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

            categoryFilter.addEventListener('change', filterRows);
            searchInput.addEventListener('input', filterRows);

            filterRows(); // lần đầu
        });
    </script>

</div>
@endsection