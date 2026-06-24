<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check login.
        if (!Auth::check()) {
            return redirect('/login');
        }

        // if (!empty($roles)) {
        //     // Ép toàn bộ mảng $roles (từ chuỗi) thành mảng các số nguyên
        //     // Ví dụ: ['1'] sẽ biến thành [1]
        //     $allowedRoles = array_map('intval', $roles);

        //     // Ép quyền của user hiện tại về số nguyên
        //     $userRole = (int)auth()->user()->role;

        //     // So sánh số 1 với mảng số [1] -> Chắc chắn khớp!
        //     if (!in_array($userRole, $allowedRoles)) {
        //         abort(403, 'Bạn không có quyền.');
        //     }
        //     // // Check role user
        //     // if (!in_array(auth()->user()->role, $roles)) {
        //     //     abort(403, 'Bạn không có quyền.');
        //     // }
        // }
        return $next($request);
    }
}
