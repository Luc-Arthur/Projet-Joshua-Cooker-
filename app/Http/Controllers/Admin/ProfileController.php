<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        // On passe l'utilisateur authentifié à la vue
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }
}
