<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class AddressController extends Controller
{
    public function setDefault(Address $address)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if ($address->user_id !== $user->id) {
        abort(403);
    }

    $user->addresses()->update(['is_default' => false]);

    $address->update(['is_default' => true]);

    return back()->with('status', 'Default address updated.');
}
}
