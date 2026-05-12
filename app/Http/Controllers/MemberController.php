<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }
if ($request->filled('paket')) {
    $query->where('paket', $request->paket);
}
        $members = $query->latest()->get();

        // 🔥 Statistik paket
        $totalMembers = Member::count();

        $byPaket = Member::selectRaw('paket, count(*) as total')
            ->groupBy('paket')
            ->pluck('total', 'paket');

        return view('members.index', compact(
            'members',
            'totalMembers',
            'byPaket'
        ));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'umur'          => 'required|integer|min:1|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp'         => 'required|string|max:20',
            'paket'         => 'required|in:1 Bulan,2 Bulan,5 Bulan,1 Tahun',
        ]);

      $expired = now();

if ($request->paket == '1 Bulan') {
    $expired = now()->addMonth();
} elseif ($request->paket == '2 Bulan') {
    $expired = now()->addMonths(2);
} elseif ($request->paket == '5 Bulan') {
    $expired = now()->addMonths(5);
} elseif ($request->paket == '1 Tahun') {
    $expired = now()->addYear();
}

Member::create([
    'nama' => $request->nama,
    'umur' => $request->umur,
    'jenis_kelamin' => $request->jenis_kelamin,
    'no_hp' => $request->no_hp,
    'paket' => $request->paket,
    'expired_at' => $expired,
]);



        return redirect()->route('members.index')
                         ->with('success', 'Member berhasil ditambahkan!');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'umur'          => 'required|integer|min:1|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp'         => 'required|string|max:20',
            'paket'         => 'required|in:1 Bulan,2 Bulan,5 Bulan,1 Tahun',
        ]);

        $member->update($request->only(
            'nama',
            'umur',
            'jenis_kelamin',
            'no_hp',
            'paket'
        ));

        return redirect()->route('members.index')
                         ->with('success', 'Data member berhasil diperbarui!');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
                         ->with('success', 'Member berhasil dihapus.');
    }
}