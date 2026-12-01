<?php

namespace App\Http\Controllers;

use App\Models\complaint;
use App\Models\ComplaintMessage;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ComplaintController extends Controller
{
    public function index()
    {
        // Untuk user biasa, hanya tampilkan aduan mereka sendiri
        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();

        if ($resident) {
            $complaints = complaint::where('resident_id', $resident->id)->paginate(5);
        } else {
            $complaints = complaint::where('id', 0)->paginate(5); // Empty result
        }

        return view('pages.complaint.index', compact('complaints'));
    }

    // Method untuk admin melihat semua aduan
    public function adminIndex()
    {
        try {
            // Menggunakan relasi dengan eager loading
            $complaints = complaint::with('resident')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('pages.complaint.admin-index', compact('complaints'));
        } catch (\Exception $e) {
            Log::error('Error in adminIndex: '.$e->getMessage());

            return redirect('/dashboard')->with('error', 'Terjadi kesalahan saat memuat data aduan. Silakan coba lagi.');
        }
    }

    /**
     * @param  int  $id
     */
    public function show($id)
    {
        $complaint = complaint::with(['resident', 'messages.user'])->findOrFail($id);

        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();
        if (! $resident || $complaint->resident_id !== $resident->id) {
            abort(403);
        }

        return view('pages.complaint.show', compact('complaint'));
    }

    /**
     * @param  int  $id
     */
    public function adminShow($id)
    {
        $complaint = complaint::with(['resident', 'messages.user'])->findOrFail($id);

        $user = Auth::user();
        if ($user->role_id != 1) {
            abort(403);
        }

        return view('pages.complaint.admin-show', compact('complaint'));
    }

    public function create()
    {
        return view('pages.complaint.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:255'],
            'content' => ['required', 'min:3', 'max:2000'],
            'photo_prof' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        // Mencari resident berdasarkan nama user yang sedang login
        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();

        // Jika resident tidak ditemukan, kembalikan error
        if (! $resident) {
            return back()->withErrors([
                'resident' => 'Data penduduk tidak ditemukan. Silakan hubungi admin untuk menambahkan data penduduk Anda.',
            ])->withInput();
        }

        $complaint = new complaint;
        $complaint->resident_id = $resident->id;
        $complaint->title = $request->title;
        $complaint->content = $request->content;

        if ($request->hasFile('photo_prof') && $request->file('photo_prof')->isValid()) {
            try {
                $file = $request->file('photo_prof');

                // Validasi MIME type untuk keamanan tambahan
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                $mimeType = $file->getMimeType();

                if (! in_array($mimeType, $allowedMimeTypes)) {
                    return back()->withErrors([
                        'photo_prof' => 'Format file tidak diizinkan. Hanya JPG, JPEG, dan PNG yang diperbolehkan.',
                    ])->withInput();
                }

                // Generate nama file unik
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $directory = 'upload';

                // Pastikan folder ada
                $fullPath = storage_path('app/public/'.$directory);
                if (! file_exists($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }

                // Simpan file menggunakan move
                $file->move($fullPath, $filename);

                // Simpan path relatif ke database
                $path = $directory.'/'.$filename;
                $complaint->photo_prof = $path;
            } catch (\Exception $e) {
                // Jangan expose detail error di production
                Log::error('File upload error: '.$e->getMessage());

                return back()->withErrors([
                    'photo_prof' => 'Gagal mengupload foto. Silakan coba lagi atau hubungi admin.',
                ])->withInput();
            }
        }

        $complaint->save();

        return redirect('/complaint')->with('success', 'Berhasil membuat aduan');
    }

    /**
     * @param  int  $id
     */
    public function edit($id)
    {
        $complaint = complaint::findOrFail($id);

        // Cek apakah aduan ini milik user yang sedang login
        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();

        if (! $resident || $complaint->resident_id !== $resident->id) {
            abort(403, 'Unauthorized. Anda tidak memiliki akses ke aduan ini.');
        }

        return view('pages.complaint.create', compact('complaint'));
    }

    /**
     * @param  int  $id
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:255'],
            'content' => ['required', 'min:3', 'max:2000'],
            'photo_prof' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        $complaint = complaint::findOrFail($id);

        // Cek apakah aduan ini milik user yang sedang login
        $user = Auth::user();
        $resident = Resident::where('name', $user->name)->first();

        if (! $resident || $complaint->resident_id !== $resident->id) {
            abort(403, 'Unauthorized. Anda tidak memiliki akses ke aduan ini.');
        }

        $complaint->title = $request->title;
        $complaint->content = $request->content;

        if ($request->hasFile('photo_prof') && $request->file('photo_prof')->isValid()) {
            $file = $request->file('photo_prof');

            // Validasi MIME type untuk keamanan tambahan
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            $mimeType = $file->getMimeType();

            if (! in_array($mimeType, $allowedMimeTypes)) {
                return back()->withErrors([
                    'photo_prof' => 'Format file tidak diizinkan. Hanya JPG, JPEG, dan PNG yang diperbolehkan.',
                ])->withInput();
            }

            try {
                // Hapus file lama jika ada
                if (! empty($complaint->photo_prof)) {
                    $oldPath = storage_path('app/public/'.$complaint->photo_prof);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                // Generate nama file unik
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $directory = 'upload';

                // Pastikan folder ada
                $fullPath = storage_path('app/public/'.$directory);
                if (! file_exists($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }

                // Simpan file menggunakan move
                $file->move($fullPath, $filename);

                // Simpan path relatif ke database
                $path = $directory.'/'.$filename;
                $complaint->photo_prof = $path;
            } catch (\Exception $e) {
                // Jangan expose detail error di production
                Log::error('File upload error: '.$e->getMessage());

                return back()->withErrors([
                    'photo_prof' => 'Gagal mengupload foto. Silakan coba lagi atau hubungi admin.',
                ])->withInput();
            }
        }

        $complaint->save();

        return redirect('/complaint')->with('success', 'Berhasil mengubah aduan');
    }

    /**
     * @param  int  $id
     */
    public function destroy($id)
    {
        $complaint = complaint::findOrFail($id);

        // Cek apakah aduan ini milik user yang sedang login (untuk user biasa)
        $user = Auth::user();
        if ($user->role_id != 1) { // Bukan admin
            $resident = Resident::where('name', $user->name)->first();
            if (! $resident || $complaint->resident_id !== $resident->id) {
                abort(403, 'Unauthorized. Anda tidak memiliki akses ke aduan ini.');
            }
        }

        // Hanya aduan dengan status 'completed' yang bisa dihapus
        if ($complaint->status !== 'completed') {
            return back()->with('error', 'Aduan hanya bisa dihapus jika statusnya sudah selesai.');
        }

        if (! empty($complaint->photo_prof)) {
            $filePath = storage_path('app/public/'.$complaint->photo_prof);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $complaint->delete();

        // Redirect berdasarkan role user
        $user = Auth::user();
        if ($user->role_id == 1) {
            return redirect('/admin/complaint')->with('success', 'Aduan yang sudah diselesaikan berhasil dihapus');
        }

        return redirect('/complaint')->with('success', 'Aduan yang sudah diselesaikan berhasil dihapus');
    }

    // Method untuk admin mengubah status aduan
    /**
     * @param  int  $id
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:new,processing,completed'],
        ]);

        $complaint = complaint::with('resident')->findOrFail($id);
        $complaint->status = $request->status;
        $complaint->save();

        return redirect('/admin/complaint')->with('success', 'Status aduan berhasil diubah');
    }

    /**
     * @param  int  $id
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => ['required', 'min:1', 'max:2000'],
        ]);

        $complaint = complaint::findOrFail($id);

        $user = Auth::user();

        if ($user->role_id == 1) {
            $senderRole = 'Admin';
        } else {
            $resident = Resident::where('name', $user->name)->first();
            if (! $resident || $complaint->resident_id !== $resident->id) {
                abort(403);
            }
            $senderRole = 'User';
        }

        ComplaintMessage::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'sender_role' => $senderRole,
            'message' => $request->message,
        ]);

        if ($user->role_id == 1) {
            return redirect('/admin/complaint/'.$complaint->id)->with('success', 'Pesan terkirim');
        }

        return redirect('/complaint/'.$complaint->id)->with('success', 'Pesan terkirim');
    }
}
