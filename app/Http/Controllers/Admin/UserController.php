<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = User::query();

        // ค้นหาผ้ใช้
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // กรองตาม role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // เรียงลำดับ
        $query->orderBy('created_at', 'desc');

        $users = $query->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $bookings = $user->bookings()
            ->with(['activities', 'foods'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.users.show', compact('user', 'bookings'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = Storage::url($request->file('avatar')->store('avatars', 'public'));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'avatar' => $avatarPath,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'สร้างผ้ใช้ใหม่เรียบร้อยแล้ว');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // อัพเดทรหัสผ่านถ้ามีการกรอก
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // จัดการรปอวตาร
        if ($request->hasFile('avatar')) {
            // ลบรปเก่าถ้ามี (ยกเว้น Google avatar)
            if ($user->avatar && !str_contains($user->avatar, 'googleusercontent.com')) {
                $oldPath = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldPath);
            }
            $data['avatar'] = Storage::url($request->file('avatar')->store('avatars', 'public'));
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'อัพเดทข้อมลผ้ใช้เรียบร้อยแล้ว');
    }

    public function destroy(User $user)
    {
        // ป้องกันไม่ให้ลบ admin คนสุดท้าย
        if ($user->role === 'admin' && User::where('role', 'admin')->count() === 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'ไม่สามารถลบผ้ดแลระบบคนสุดท้ายได้');
        }

        // ป้องกันไม่ให้ผ้ใช้ลบตัวเอง
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'ไม่สามารถลบบัชีของตัวเองได้');
        }

        // ลบรปอวตาร (ยกเว้น Google avatar)
        if ($user->avatar && !str_contains($user->avatar, 'googleusercontent.com')) {
            $oldPath = str_replace('/storage/', '', $user->avatar);
            Storage::disk('public')->delete($oldPath);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'ลบผ้ใช้เรียบร้อยแล้ว');
    }

    public function toggle(User $user)
    {
        // ป้องกันไม่ให้ปิดใช้งาน admin คนสุดท้าย
        if ($user->role === 'admin' && User::where('role', 'admin')->where('is_active', true)->count() === 1) {
            return response()->json([
                'success' => false,
                'message' => 'ไม่สามารถปิดใช้งานผ้ดแลระบบคนสุดท้ายได้'
            ]);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'success' => true,
            'message' => $user->is_active ? 'เปิดใช้งานแล้ว' : 'ปิดใช้งานแล้ว',
            'is_active' => $user->is_active
        ]);
    }
}
