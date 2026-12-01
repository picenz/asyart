<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Address;
use App\Models\Orders;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function orders(Request $request): View
    {
        $orders = Orders::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(5);

        return view('profile.orders', [
            'user' => $request->user(),
            'orders' => $orders,
        ]);
    }

    // Menampilkan daftar alamat
    public function addresses(Request $request): View
    {
        $addresses = Address::where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('addresses', [
            'user' => $request->user(),
            'addresses' => $addresses,
        ]);
    }

    // Update profil user
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];
        $user->name = trim($data['first_name'] . ' ' . $data['last_name']);
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    // Hapus akun user
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // Menampilkan form tambah alamat
    public function create(): View
    {
        return view('profile.addresses-create');
    }

    // Menampilkan form edit alamat
    public function editAddress(Request $request, Address $address): View
    {
        $address = $request->user()->addresses()
            ->findOrFail($address->id);

        return view('profile.edit-address', compact('address'));
    }

    // Menyimpan alamat baru
    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'address_name' => ['required', 'string', 'max:50'],
            'full_address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($data, $user) {
            $isDefault = !empty($data['is_default'])
                || !$user->addresses()->exists();

            if ($isDefault) {
                $user->addresses()->update([
                    'is_default' => false,
                ]);
            }

            $user->addresses()->create([
                'recipient_name' => $data['recipient_name'],
                'label' => $data['address_name'],
                'address' => $data['full_address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'],
                'country' => $data['country'],
                'phone' => $data['phone'],
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('profile.addresses')
            ->with('success', 'Address saved successfully.');
    }

    // Update alamat
    public function updateAddress(Request $request, Address $address): RedirectResponse
    {
        $address = $request->user()->addresses()
            ->findOrFail($address->id);

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'address_name' => ['required', 'string', 'max:50'],
            'full_address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $address, $request) {
            // Jika checkbox dicentang, jadikan alamat ini sebagai default.
            // Jika tidak dicentang, status default sebelumnya tetap dipertahankan.
            $isDefault = !empty($data['is_default'])
                ? true
                : $address->is_default;

            if ($isDefault) {
                $request->user()->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                'recipient_name' => $data['recipient_name'],
                'label' => $data['address_name'],
                'address' => $data['full_address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'],
                'country' => $data['country'],
                'phone' => $data['phone'],
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('profile.addresses')
            ->with('success', 'Address updated successfully.');
    }

    // Hapus alamat
    public function deleteAddress(Request $request, Address $address): RedirectResponse
    {
        $address = $request->user()->addresses()
            ->findOrFail($address->id);

        DB::transaction(function () use ($address, $request) {
            $wasDefault = $address->is_default;

            $address->delete();

            // Jika alamat default dihapus, pilih alamat terbaru sebagai default.
            if ($wasDefault) {
                $request->user()->addresses()
                    ->latest()
                    ->first()
                    ?->update(['is_default' => true]);
            }
        });

        return redirect()->route('profile.addresses')
            ->with('success', 'Address deleted successfully.');
    }

    // Mengatur alamat default
    public function setDefaultAddress(Request $request, Address $address): RedirectResponse
    {
        $address = $request->user()->addresses()
            ->findOrFail($address->id);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);
        });

        return redirect()->route('profile.addresses')
            ->with('success', 'Default address updated successfully.');
    }

    // Detail pesanan customer
    public function orderDetail($id)
    {
        $order = Orders::with('payment')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('profile.order-detail', compact('order'));
    }
}
