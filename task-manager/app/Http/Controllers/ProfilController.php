<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Models\Profil;
use App\Models\User;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function showUserByID($id)
    {
        $profile = Profil::where('user_id', $id)->firstOrfail();
        if ($profile) {
            return response()->json($profile, 200);
        } else {
            return response()->json(['message' => 'Profile not found'], 404);
        }
    }

    public function store(StoreProfileRequest $request)
    {
        $profile = Profil::create($request->validated());
        return response()->json(
            [
                'profile' => $profile,
                'message' => 'Profile created successfully'
            ],
            201
        );
    }


    function updateProfileByID()
    {
        // bech ne5demha b3d
    }
}
