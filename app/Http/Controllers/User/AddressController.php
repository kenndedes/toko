<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = UserAddress::where('user_id', auth()->id())
            ->orderBy('is_primary', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('user.addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'nama_penerima' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:15',
            'alamat_lengkap' => 'required|string',
            'provinsi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:5',
            'catatan' => 'nullable|string',
            'is_primary' => 'boolean',
        ]);

        DB::transaction(function () use ($validated) {
            // If this is set as primary, unset all other primary addresses
            if (!empty($validated['is_primary'])) {
                UserAddress::where('user_id', auth()->id())
                    ->update(['is_primary' => false]);
            }

            UserAddress::create([
                'user_id' => auth()->id(),
                ...$validated
            ]);
        });

        return redirect()->route('user.addresses.index')->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function edit(UserAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.addresses.edit', compact('address'));
    }

    public function update(Request $request, UserAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'nama_penerima' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:15',
            'alamat_lengkap' => 'required|string',
            'provinsi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:5',
            'catatan' => 'nullable|string',
            'is_primary' => 'boolean',
        ]);

        DB::transaction(function () use ($validated, $address) {
            // If this is set as primary, unset all other primary addresses
            if (!empty($validated['is_primary'])) {
                UserAddress::where('user_id', auth()->id())
                    ->where('id', '!=', $address->id)
                    ->update(['is_primary' => false]);
            }

            $address->update($validated);
        });

        return redirect()->route('user.addresses.index')->with('success', 'Alamat berhasil diperbarui!');
    }

    public function destroy(UserAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();

        return back()->with('success', 'Alamat berhasil dihapus!');
    }

    public function setPrimary(UserAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        DB::transaction(function () use ($address) {
            UserAddress::where('user_id', auth()->id())
                ->update(['is_primary' => false]);
            
            $address->update(['is_primary' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diatur!');
    }

    public function getAddress(UserAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        return response()->json($address);
    }
}
