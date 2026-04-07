<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('orders')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }
    
    public function show(User $user)
    {
        $user->load('orders');
        return view('admin.users.show', compact('user'));
    }
    
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'អ្នកមិនអាចលុបគណនីខ្លួនឯងបានទេ!');
        }
        
        $user->delete();
        return back()->with('success', 'អ្នកប្រើប្រាស់ត្រូវបានលុបដោយជោគជ័យ!');
    }
    
    public function toggleAdmin(User $user)
    {
        $user->is_admin = !$user->is_admin;
        $user->save();
        
        $role = $user->is_admin ? 'Admin' : 'អតិថិជន';
        return back()->with('success', "តួនាទីរបស់ {$user->name} ត្រូវបានផ្លាស់ប្តូរទៅជា {$role}!");
    }
    
    public function resetPassword(Request $request, User $user)
    {
        // ពិនិត្យទិន្នន័យ
        $request->validate([
            'new_password' => 'required|min:8|confirmed'
        ]);
        
        // កំណត់ពាក្យសម្ងាត់ថ្មី
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        // ប្រសិនបើជា AJAX request ត្រឡប់ JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "ពាក្យសម្ងាត់របស់ {$user->name} ត្រូវបានកំណត់ថ្មីដោយជោគជ័យ!"
            ]);
        }
        
        // ប្រសិនបើជា form submission ធម្មតា
        return redirect()->back()->with('success', "ពាក្យសម្ងាត់របស់ {$user->name} ត្រូវបានកំណត់ថ្មីដោយជោគជ័យ!");
    }
}