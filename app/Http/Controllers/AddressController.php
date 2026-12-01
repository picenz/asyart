<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())->get();

        return view('profile.addresses', compact('addresses'));
    }

    public function edit($id)
    {
        $address = Address::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('profile.edit-address', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'address_name' => 'required|string|max:255',
            'full_address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'phone' => 'required|string',
        ]);

        $address = Address::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $address->update($request->only([
            'address_name',
            'full_address',
            'city',
            'postal_code',
            'phone',
        ]));

        return redirect()
            ->route('profile.addresses')
            ->with('success', 'Alamat berhasil diperbarui!');
    }
}
