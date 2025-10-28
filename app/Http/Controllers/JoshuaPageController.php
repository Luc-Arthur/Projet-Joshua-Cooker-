<?php

namespace App\Http\Controllers;
use App\Models\BioPhoto;
use App\Models\Bibliography;
use App\Models\User;

use Illuminate\Http\Request;

class JoshuaPageController extends Controller
{
    public function index()
    {
        $photos = BioPhoto::orderBy('display_order')->get();
        // On suppose que l'admin est l'utilisateur avec l'ID 1. C'est une simplification.
        $user = User::find(1);
        $bibliographies = Bibliography::orderBy('display_order')->get(); // ON AJOUTE ÇA

        return view('joshua.index', compact('photos', 'user', 'bibliographies'));
    }
}
