<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const SESSION_KEY = 'users_index_filters';

    /**
     * Hiển thị danh sách tài khoản.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Xóa bộ lọc đã lưu.
        if ($request->boolean('reset')) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()->route('users.index');
        }

        // Lưu bộ lọc vào session khi người dùng tìm kiếm.
        if ($request->hasAny(['keyword', 'role_id', 'status'])) {
            $filters = $request->only([
                'keyword',
                'role_id',
                'status',
            ]);

            $request->session()->put(self::SESSION_KEY, $filters);
        } else {
            $filters = $request->session()->get(self::SESSION_KEY, []);
        }

        // Truy vấn danh sách tài khoản.
        $query = User::with('role');

        // Tìm kiếm theo họ tên hoặc email.
        if (!empty($filters['keyword'])) {
            $keyword = trim($filters['keyword']);

            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('full_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo vai trò.
        if (!empty($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        // Lọc theo trạng thái.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $users = $query
            ->orderBy('user_id')
            ->paginate(10)
            ->withQueryString();

        // Danh sách vai trò dùng cho bộ lọc.
        $roles = Role::orderBy('role_name')->get();

        return view('users.index', compact('users', 'roles', 'filters'));
    }

    /**
     * Hiển thị biểu mẫu thêm tài khoản.
     */
    public function create(): View
    {
        $roles = Role::orderBy('role_name')->get();

        $backFilters = session(self::SESSION_KEY, []);

        return view('users.create', compact('roles', 'backFilters'));
    }

    /**
     * Lưu tài khoản mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'role_id' => [
                'required',
                'string',
                'exists:roles,role_id',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò được chọn không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        // Tạo mã tài khoản tiếp theo.
        $lastNumber = User::query()
            ->whereRaw("user_id REGEXP '^USER_[0-9]+$'")
            ->selectRaw(
                "MAX(CAST(SUBSTRING(user_id, 6) AS UNSIGNED)) as max_number"
            )
            ->value('max_number');

        $nextNumber = ((int) $lastNumber) + 1;
        $userId = 'USER_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Lưu tài khoản mới.
        $user = User::create([
            'user_id' => $userId,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'status' => 'active',
        ]);

        return redirect()
            ->route('users.show', $user->user_id)
            ->with('success', 'Thêm tài khoản thành công.');
    }

    /**
     * Hiển thị thông tin chi tiết tài khoản.
     */
    public function show(string $user_id): View
    {
        $user = User::with('role')
            ->where('user_id', $user_id)
            ->firstOrFail();

        $backFilters = session(self::SESSION_KEY, []);

        return view('users.show', compact('user', 'backFilters'));
    }

    /**
     * Hiển thị biểu mẫu cập nhật tài khoản.
     */
    public function edit(string $user_id): View
    {
        $user = User::where('user_id', $user_id)
            ->firstOrFail();

        $roles = Role::orderBy('role_name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Cập nhật thông tin tài khoản.
     */
    public function update(Request $request, string $user_id): RedirectResponse
    {
        $user = User::with('role')
            ->where('user_id', $user_id)
            ->firstOrFail();

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(
                    $user->user_id,
                    'user_id'
                ),
            ],
            'role_id' => [
                'required',
                'string',
                'exists:roles,role_id',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò được chọn không hợp lệ.',
            'status.required' => 'Vui lòng chọn trạng thái tài khoản.',
            'status.in' => 'Trạng thái tài khoản không hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        // Kiểm tra tài khoản đang đăng nhập.
        $isCurrentUser = Auth::id() === $user->user_id;

        if ($isCurrentUser) {
            // Không cho phép tự thay đổi vai trò hoặc trạng thái.
            if (
                $validated['role_id'] !== $user->role_id
                || $validated['status'] !== $user->status
            ) {
                return back()
                    ->withInput($request->except([
                        'password',
                        'password_confirmation',
                    ]))
                    ->with('error', 'Bạn không thể tự thay đổi vai trò hoặc trạng thái tài khoản của chính mình.');
            }
        }

        // Xác định vai trò mới.
        $newRole = Role::where('role_id', $validated['role_id'])
            ->firstOrFail();

        // Kiểm tra có đang loại bỏ quyền quản trị của một
        // quản trị viên đang hoạt động hay không.
        $removingActiveAdmin =
            $user->role?->role_name === 'administrator'
            && $user->status === 'active'
            && (
                $newRole->role_name !== 'administrator'
                || $validated['status'] !== 'active'
            );

        if ($removingActiveAdmin) {
            $activeAdminCount = User::where('status', 'active')
                ->whereHas('role', function ($query) {
                    $query->where('role_name', 'administrator');
                })
                ->count();

            if ($activeAdminCount <= 1) {
                return back()
                    ->withInput($request->except([
                        'password',
                        'password_confirmation',
                    ]))
                    ->with('error', 'Không thể khóa hoặc thay đổi vai trò của quản trị viên cuối cùng đang hoạt động.');
            }
        }

        // Cập nhật thông tin cơ bản.
        $user->full_name = $validated['full_name'];
        $user->email = $validated['email'];
        $user->role_id = $validated['role_id'];
        $user->status = $validated['status'];

        // Chỉ cập nhật mật khẩu khi người dùng nhập mật khẩu mới.
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('users.show', $user->user_id)
            ->with('success', 'Cập nhật tài khoản thành công.');
    }

    /**
     * Xóa tài khoản nếu chưa phát sinh dữ liệu liên quan.
     */
    public function destroy(string $user_id): RedirectResponse
    {
        $user = User::with('role')
            ->where('user_id', $user_id)
            ->firstOrFail();

        // Không cho phép tự xóa tài khoản đang đăng nhập.
        if (Auth::id() === $user->user_id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Bạn không thể xóa tài khoản đang đăng nhập.');
        }

        // Không cho xóa tài khoản đã có tài liệu.
        if ($user->documents()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Không thể xóa tài khoản vì đã có tài liệu được tạo. Bạn có thể khóa tài khoản thay thế.');
        }

        // Không cho xóa tài khoản đã có lịch sử phân loại.
        if ($user->classificationHistories()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Không thể xóa tài khoản vì đã có lịch sử phân loại. Bạn có thể khóa tài khoản thay thế.');
        }

        // Không cho xóa quản trị viên cuối cùng đang hoạt động.
        if (
            $user->role?->role_name === 'administrator'
            && $user->status === 'active'
        ) {
            $activeAdminCount = User::where('status', 'active')
                ->whereHas('role', function ($query) {
                    $query->where('role_name', 'administrator');
                })
                ->count();

            if ($activeAdminCount <= 1) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'Không thể xóa quản trị viên cuối cùng đang hoạt động.');
            }
        }

        try {
            DB::transaction(function () use ($user) {
                $user->delete();
            });
        } catch (\Illuminate\Database\QueryException $exception) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Không thể xóa tài khoản vì vẫn còn dữ liệu liên quan trong hệ thống.');
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Xóa tài khoản thành công.');
    }

}
