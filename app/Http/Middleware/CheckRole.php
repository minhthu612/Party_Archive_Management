<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Check whether the authenticated user has the required role.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        // Kiểm tra người dùng đã đăng nhập
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Lấy vai trò của người dùng
        $userRole = $request->user()->role;

        // Kiểm tra người dùng có vai trò hợp lệ
        if (!$userRole || !in_array($userRole->role_name, $roles, true)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        return $next($request);
    }
}
