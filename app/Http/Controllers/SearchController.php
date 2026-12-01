<?php

namespace App\Http\Controllers;

use App\Models\complaint;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (empty($query)) {
            return back()->with('error', 'Masukkan kata kunci untuk mencari');
        }

        $user = Auth::user();
        $results = [];

        if ($user->role_id == 1) {
            // Admin: bisa search aduan dan penduduk
            $complaints = complaint::with('resident')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', '%'.$query.'%')
                        ->orWhere('content', 'like', '%'.$query.'%');
                })
                ->orderBy('created_at', 'desc')
                ->get();

            $residents = Resident::where(function ($q) use ($query) {
                $q->where('name', 'like', '%'.$query.'%')
                    ->orWhere('nik', 'like', '%'.$query.'%')
                    ->orWhere('address', 'like', '%'.$query.'%');
            })
                ->orderBy('name', 'asc')
                ->get();

            $results = [
                'complaints' => $complaints,
                'residents' => $residents,
                'query' => $query,
                'isAdmin' => true,
            ];
        } else {
            // User biasa: hanya search aduan mereka sendiri
            $resident = Resident::where('name', $user->name)->first();

            if ($resident) {
                $complaints = complaint::where('resident_id', $resident->id)
                    ->where(function ($q) use ($query) {
                        $q->where('title', 'like', '%'.$query.'%')
                            ->orWhere('content', 'like', '%'.$query.'%');
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $complaints = collect();
            }

            $results = [
                'complaints' => $complaints,
                'query' => $query,
                'isAdmin' => false,
            ];
        }

        return view('pages.search.results', $results);
    }
}
