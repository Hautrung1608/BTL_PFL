<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Quản lý tài khoản người dùng (chỉ Admin). */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('reader')
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->when($request->q, fn ($q, $kw) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$kw}%")
                ->orWhere('email', 'like', "%{$kw}%")))
            ->orderBy('role')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => User::ROLE_LIBRARIAN]), 'readers' => $this->readerOptions()]);
    }

    public function store(Request $request)
    {
        User::create($this->validated($request));

        return redirect()->route('users.index')->with('success', 'Đã tạo tài khoản.');
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user, 'readers' => $this->readerOptions($user)]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        if ($user->is($request->user()) && $data['role'] !== User::ROLE_ADMIN) {
            return back()->withInput()->with('error', 'Bạn không thể tự hạ quyền quản trị của chính mình.');
        }
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Đã cập nhật tài khoản.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Bạn không thể xóa tài khoản đang đăng nhập.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Đã xóa tài khoản.');
    }

    /** Độc giả chưa có tài khoản (cộng độc giả đang gắn với tài khoản đang sửa). */
    private function readerOptions(?User $user = null)
    {
        return Reader::whereDoesntHave('user')
            ->when($user?->reader_id, fn ($q, $id) => $q->orWhere('id', $id))
            ->orderBy('full_name')
            ->get();
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(6)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'reader_id' => [
                'nullable', 'required_if:role,'.User::ROLE_READER, 'exists:readers,id',
                Rule::unique('users', 'reader_id')->ignore($user),
            ],
        ], [
            'reader_id.required_if' => 'Tài khoản độc giả phải liên kết với một hồ sơ độc giả.',
            'reader_id.unique' => 'Độc giả này đã có tài khoản.',
        ], [
            'name' => 'họ tên', 'password' => 'mật khẩu', 'role' => 'vai trò', 'reader_id' => 'hồ sơ độc giả',
        ]);

        if ($data['role'] !== User::ROLE_READER) {
            $data['reader_id'] = null;
        }

        return $data;
    }
}
