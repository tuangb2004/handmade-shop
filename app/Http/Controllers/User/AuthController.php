<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class AuthController extends Controller
{
    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'         => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6|confirmed',
        ]);

        // Tạo user mới
        $user = User::create([
            'name'           => $request->name,
            'phone'   => $request->phone,
            'email'         => $request->email,
            'password'       => Hash::make($request->password),
            'role'        => 'user',
            'email_verified_at'   => null,
        ]);

        // Nếu model implement MustVerifyEmail, gửi email xác thực
        if ($user instanceof MustVerifyEmail) {
            $user->sendEmailVerificationNotification();
        }

        // Đăng nhập ngay
        Auth::login($user);

        return redirect()->route('verification.notice')
            ->with('success', 'Vui lòng kiểm tra email để xác thực tài khoản.');
    }

    // Hiển thị form đăng nhập
    public function showLoginForm(Request $request)
    {
        $redirect = $request->get('redirect', null);
        return view('auth.login', compact('redirect'));
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Lấy user theo email
        $user = User::where('email', $request->email)->first();

        // Nếu user không tồn tại hoặc đã bị vô hiệu hóa
        if (!$user) {
            return back()->with('error', 'Email hoặc mật khẩu không đúng.');
        }

        if ($user->is_active == 0) {
            return back()->with('error', 'Tài khoản của bạn đã bị vô hiệu hóa.');
        }

        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Nếu là admin thì redirect tới /admin
            if ($user->role === 'admin') {
                return redirect('/admin')->with('success', 'Chào mừng Admin!');
            }

            // Nếu có redirect đặc biệt (ví dụ từ cart)
            if ($request->has('redirect') && $request->redirect === 'cart') {
                return redirect()->route('cart.index')->with('success', 'Đăng nhập thành công!');
            }

            // User bình thường
            return redirect()->route('welcome')->with('success', 'Đăng nhập thành công!');
        }

        return back()->with('error', 'Email hoặc mật khẩu không đúng.');
    }




    // Xử lý đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.showLogin')->with('success', 'Bạn đã đăng xuất.');
    }

    /* =============================
     |   API AUTH (JSON Response)
     ============================== */

    // Đăng ký API
    public function apiRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'is_active'=> 1,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Đăng ký thành công',
            'user'    => $user,
        ], 201);
    }

    // Đăng nhập API
    public function apiLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status'  => false,
                'message' => 'Email hoặc mật khẩu không đúng.',
            ], 401);
        }

        $user = Auth::user();

        if ($user->is_active == 0) {
            return response()->json([
                'status'  => false,
                'message' => 'Tài khoản đã bị vô hiệu hóa.',
            ], 403);
        }

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Đăng nhập thành công',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    // Đăng xuất API
    public function apiLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Đăng xuất thành công',
        ]);
    }

    // Lấy profile API
    public function apiProfile(Request $request)
    {
        return response()->json([
            'status' => true,
            'user'   => $request->user(),
        ]);
    }
}
