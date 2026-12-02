<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ======================
    //   ACCOUNT REQUEST PAGE
    // ======================
    public function account_request_view()
    {
        $users = User::where('status', 'submitted')->get();
        $residents = Resident::all(); // FIX: tidak pakai user_id

        return view('pages.account-request.index', [
            'users' => $users,
            'residents' => $residents,
        ]);
    }

    // ======================
    //   LIST ACCOUNT PAGE
    // ======================
    public function account_list_view(Request $request)
    {
        $q = trim($request->input('q', ''));
        $status = $request->input('status', '');

        $users = User::where('role_id', 2)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->get();

        return view('pages.account-list.index', [
            'users' => $users,
        ]);
    }

    // ======================
    //   APPROVE WITHOUT RESIDENT RELATION
    // ======================
    /**
     * @param  int  $id
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return redirect('/user')->with('success', 'Akun berhasil diaktifkan!');
    }

    /**
     * @param  int  $id
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return redirect('/user')->with('deleted', 'Akun berhasil dinonaktifkan!');
    }

    // ======================
    //   PROFILE VIEW
    // ======================
    public function profile_view()
    {
        return view('pages.profile.index');
    }

    // ======================
    //   UPDATE PROFILE
    // ======================
    /**
     * @param  int  $userId
     */
    public function update_profile(Request $request, $userId)
    {
        $validateData = $request->validate([
            'name' => 'required|min:3',
        ]);

        $user = User::findOrFail($userId);
        $user->name = $request->input('name');
        $user->save();

        return back()->with('success', 'Berhasil Mengubah Profil');
    }

    public function change_password_view()
    {
        return view('pages.profile.change-password');
    }

    /**
     * @param  int  $userId
     */
    public function change_password(Request $request, $userId)
    {
        $request->validate([
            'old_password' => 'required|min:8',
            'new_password' => 'required|min:8',
        ]);

        $user = User::findOrFail($userId);

        // Cek password lama
        $oldPasswordValid = Hash::check($request->old_password, $user->password);

        if (! $oldPasswordValid) {
            return back()->with('error', 'Gagal mengubah password, password lama tidak valid');
        }

        // Simpan password baru dalam HASH
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Berhasil Mengubah Password');
    }

    // ======================
    //   APPROVE VIEW WITHOUT RELATION
    // ======================
    /**
     * @param  int  $id
     */
    public function approveView($id)
    {
        $user = User::findOrFail($id);
        $residents = Resident::all(); // FIX: tidak pakai user_id

        return view('users.approve', compact('user', 'residents'));
    }

    // ======================
    //   APPROVE USER ONLY
    // ======================
    /**
     * @param  int  $id
     */
    public function approveWithResident(Request $request, $id)
    {
        // Tidak ada resident_id dipakai karena tidak ada relasi
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return redirect('/user-requests')->with('success', 'Akun berhasil disetujui!');
    }
}
