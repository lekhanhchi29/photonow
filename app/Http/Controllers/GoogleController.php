<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    // Chuyển hướng người dùng sang Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Xử lý callback từ Google
    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            // Tìm user theo google_id HOẶC email
            $finduser = User::where('google_id', $user->id)
                            ->orWhere('email', $user->email)
                            ->first();

            if ($finduser) {
                // Nếu đã có user, cập nhật google_id nếu chưa có và đăng nhập
                if (!$finduser->google_id) {
                    $finduser->update(['google_id' => $user->id]);
                }
                Auth::login($finduser);
            } else {
                // Nếu chưa có, tạo mới với Role mặc định là 'customer'
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id'=> $user->id,
                    'password' => encrypt('password_google_dummy'),
                    'phone' => '', // Dummy phone
                    'date' => now()->format('Y-m-d'), // Dummy date
                    'avatar' => $user->avatar,
                    'role' => User::ROLE_CUSTOMER, 
                ]);

                Auth::login($newUser);

                // Chuyển hướng người dùng mới tới trang Profile và yêu cầu cập nhật thông tin
                return redirect()->route('customer.profile.index')
                                 ->with('require_update', true)
                                 ->with('error', 'Vui lòng cập nhật Số điện thoại và Ngày sinh để có thể sử dụng các dịch vụ đặt lịch!');
            }

            // Điều hướng dựa trên Role sau khi đăng nhập thành công
            return redirect($this->getRedirectUrl(Auth::user()));

        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google Login Error: ' . $e->getMessage() . ' Line: ' . $e->getLine());
            return redirect('login')->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    protected function getRedirectUrl($user)
    {
        return match ($user->role) {
            User::ROLE_ADMIN        => '/dashboard',
            User::ROLE_PHOTOGRAPHER => '/photographer/profile/index',
            default                 => '/',
        };
    }
}
