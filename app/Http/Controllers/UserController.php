<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

class UserController extends Controller
{
    // ---- Admin akun admin ----
    public function adminIndex()
    {
        $admins    = User::where('role', 'admin')->latest()->paginate(10, ['*'], 'admin_page');
        $operators = User::where('role', 'operator')->latest()->paginate(10, ['*'], 'op_page');
        return view('admin.users.index', compact('admins', 'operators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'role'  => 'required|in:admin,operator',
        ]);

        // Password = 4 karakter pertama + row number
        $count    = User::count() + 1;
        $password = substr($request->email, 0, 4) . $count;

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($password),
            'role'     => $request->role,
        ]);

        return back()->with('success', "Account created. Password: {$password}");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $data = $request->only('name', 'email');
        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);
        return back()->with('success', 'Account updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }
        $user->delete();
        return back()->with('success', 'Account deleted.');
    }

    public function resetPassword(User $user)
    {
        $count    = $user->id;
        $password = substr($user->email, 0, 4) . $count;
        $user->update(['password' => Hash::make($password)]);
        return back()->with('success', "Password reset to: {$password}");
    }

    public function exportExcel(string $role)
    {
        $users = User::where('role', $role)->get();
        $excelData = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head><body>';
        $excelData .= '<table border="1">';
        $excelData .= '<tr><th>Name</th><th>Email</th></tr>';

        foreach ($users as $u) {
            $excelData .= '<tr>';
            $excelData .= '<td>'.htmlspecialchars($u->name, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '<td>'.htmlspecialchars($u->email, ENT_QUOTES, 'UTF-8').'</td>';
            $excelData .= '</tr>';
        }

        $excelData .= '</table></body></html>';

        return Response::make($excelData, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$role}-accounts.xls\"",
        ]);
    }

    // ---- Staff edit akun ----
    public function staffEdit()
    {
        $user = Auth::user();
        return view('staff.users.edit', compact('user'));
    }

    public function staffUpdate(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $data = $request->only('name', 'email');
        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);
        return back()->with('success', 'Profile updated successfully.');
    }
}
