@extends('layouts.admin')

@section('content')
<div class="section-container user">
    <h2 class="section-title">Danh sách người dùng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-add mb-3" onclick="window.location='{{ route('admin.users.create') }}'">
        + Thêm người dùng
    </button>

    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th style="width:5%;">ID</th>
                <th style="width:20%;">Tên</th>
                <th style="width:25%;">Email</th>
                <th style="width:10%;">Vai trò</th>
                <th style="width:10%;">Trạng thái</th>
                <th style="width:30%;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td style="width:5%;">{{ $user->id }}</td>
                <td style="width:20%;">{{ $user->name }}</td>
                <td style="width:25%;">{{ $user->email }}</td>
                <td style="width:10%;">{{ ucfirst($user->role) }}</td>
                <td style="width:10%;">
                    @if($user->is_active)
                        <span class="text-success">Hoạt động</span>
                    @else
                        <span class="text-danger">Vô hiệu hóa</span>
                    @endif
                </td>
                <td style="width:30%;">
                    <div class="action-buttons d-flex gap-2 flex-wrap align-items-center">
                        <button class="btn btn-info btn-sm" onclick="window.location='{{ route('admin.users.show', $user->id) }}'">Xem</button>
                        <button class="btn btn-edit btn-sm" onclick="window.location='{{ route('admin.users.edit', $user->id) }}'">Sửa</button>

                        @if($user->is_active)
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Bạn chắc chắn vô hiệu hóa người dùng này?')" class="btn btn-delete btn-sm">Vô hiệu hóa</button>
                        </form>
                        @else
                        <form action="{{ route('admin.users.activate', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button onclick="return confirm('Bạn chắc chắn kích hoạt lại người dùng này?')" class="btn btn-success btn-sm">Kích hoạt</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Không có người dùng nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-container mt-3">
        {{ $users->links() }}
    </div>
</div>

<style>
/* Flex container cho các nút hành động */
.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    align-items: center;
}

/* Responsive: thu nhỏ nút trên mobile */
@media (max-width: 576px) {
    .action-buttons button {
        flex: 1 1 100%;
        margin-bottom: 5px;
    }
}
</style>
@endsection
