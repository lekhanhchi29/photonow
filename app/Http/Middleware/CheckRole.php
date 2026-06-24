<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Nếu có yêu cầu check quyền từ Route gửi qua
        if (!empty($roles)) {

            // Ép toàn bộ mảng quyền nhận từ Route (chuỗi) thành mảng số nguyên
            $allowedRoles = array_map('intval', $roles);

            // Ép quyền của user hiện tại đang đăng nhập về số nguyên
            $userRole = (int)auth()->user()->role;

            // Kiểm tra nghiêm ngặt xem quyền của user có nằm trong danh sách được phép không
            if (!in_array($userRole, $allowedRoles, true)) {
                abort(403, 'Bạn không có quyền truy cập vào tính năng này.');
            }
        }

        return $next($request);
    }
}
