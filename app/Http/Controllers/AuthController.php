<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Otp;
use App\Models\Photographer;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect($this->getRedirectUrl(Auth::user()));
        }
        return view("auth.login");
    }

    public function postLogin(Request $request)
    {
        $param = $request->all();
        $credentials = [
            "email"    => $param["email"],
            "password" => $param["password"]
        ];
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Login success
            return redirect()->intended($this->getRedirectUrl(Auth::user()));
        }
        // Login fail
        return redirect('/login');
    }

    protected function getRedirectUrl($user)
    {
        return match ($user->role) {
            User::ROLE_ADMIN        => '/dashboard',
            User::ROLE_PHOTOGRAPHER => '/photographer/profile/index',
            default                 => '/',
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerCustomer()
    {
        return view('auth.register_customer');
    }

    public function postRegisterCustomer(Request $request)
    {
        $request->validate([
            'email' => 'unique:users,email,'
        ]);
        $param = $request->all();
        $user = User::create([
            'name'     => $param['name'],
            'date'     => $param['date'],
            'email'    => $param['email'],
            'phone'    => $param['phone'],
            'password' => Hash::make($param['password']),
        ]);
        return redirect('/login');
    }

    public function registerPhotographer()
    {
        $locations = Location::get();
        return view('auth.register_photographer', compact('locations'));
    }

    public function postRegisterPhotographer(Request $request)
    {
        $request->validate([
            'email' => 'unique:users,email,'
        ]);
        $param = $request->all();
        $user = User::create([
            'name'     => $param['name'],
            'date'     => $param['date'],
            'email'    => $param['email'],
            'phone'    => $param['phone'],
            'password' => Hash::make($param['password']),
            'role'     => 2
        ]);
        Photographer::create([
            'user_id'     => $user->id,
            'location_id' => $param['location'],
            'exp_years'   => $param['experience'],
            'devices'     => $param['devices'],

            'bio'            => '',
            'rating'         => 0,
            'rating_id'      => 0,
            'status'         => 1,   // Giả sử 1 là trạng thái 'chờ duyệt'
            'address'        => '',  // <-- Fix lỗi hiện tại của bạn
            'gender'         => 0,   // Hoặc '' tùy kiểu dữ liệu bạn set
            'link_profile'   => '',
            'cccd_front'     => '',
            'cccd_back'      => '',
            'woking_model'   => 1,  // Cột này trong DB của bạn đang bị viết sai chính tả chữ 'working' nhé :D
            'bank_name'      => '',
            'account_number' => '',
            'account_name'   => '',
            'tax_code'       => '',
        ]);

        return redirect('/login');
    }

    // Hien thi giao dien quen mat khau
    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    // Tao mat khau ngau nhien
    private function randomPassword($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()';
        return substr(str_shuffle($characters), 0, $length);
    }

    // Dat lai mat khau
    public function resetPassword(Request $request)
    {
        // Cau hinh thoi gian dem nguoc
        $delay = 60;
        $lastTime = session('last_reset_time');
        if ($lastTime && (time() - $lastTime < $delay)) {
            $remaining = $delay - (time() - $lastTime);
            return redirect()->back()->with('error', "Vui lòng đợi {$remaining} giây nữa để tiếp tục.");
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $newPassword = $this->randomPassword(8);
            $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
            $user->save();
            session(['last_reset_time' => time()]);
            // Gui mail
            Mail::send('auth.mail_template', ['password' => $newPassword], function ($message) use ($user, $newPassword) {
                $message->to($user->email);
                $message->subject('Photonow - Mật khẩu mới của bạn');
            });
            return redirect()->back()->with('success', "Mật khẩu mới đã được gửi!");
        }
        return redirect()->back();
    }
}
