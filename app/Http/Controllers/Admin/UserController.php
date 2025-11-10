<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ==========================================================================================================
    // ===                                                     API                                            ===
    // ==========================================================================================================
    // Danh sách user (phân trang + tìm kiếm)
    public function apiIndex(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // Tạo user mới
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = 1;

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thêm người dùng thành công',
            'data' => $user
        ]);
    }

    // Xem chi tiết user
    public function apiShow($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    // Cập nhật user
    public function apiUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // giữ nguyên password cũ
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật người dùng thành công',
            'data' => $user
        ]);
    }

    // Vô hiệu hóa user
    public function apiDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = 0;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Người dùng đã bị vô hiệu hóa.'
        ]);
    }

    // Kích hoạt lại user
    public function apiActivate($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = 1;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Người dùng đã được kích hoạt.',
            'data' => $user
        ]);
    }
    // ==========================================================================================================
    // ===                                                     WEB                                            ===
    // ==========================================================================================================
    /**
     * Hiển thị danh sách người dùng.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }
    /**
     * Hiển thị form tạo người dùng mới.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Lưu người dùng mới vào CSDL.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'Thêm người dùng thành công.');
    }
    /**
     * Hiển thị chi tiết người dùng.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
    /**
     * Hiển thị form chỉnh sửa người dùng.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    /**
     * Cập nhật thông tin người dùng.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
        ]);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công.');
    }
    /**
     * Xóa người dùng.
     */
    public function destroy(User $user)
    {
        // Thay vì xóa, chuyển trạng thái is_active = 0
        $user->is_active = 0;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã bị vô hiệu hóa.');
    }

    // Nếu muốn kích hoạt lại
    public function activate(User $user)
    {
        $user->is_active = 1;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã được kích hoạt.');
    }
}
