<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Models\User;
use App\Models\BioPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactPageController extends Controller
{
    public function index()
    {
        $admin = User::find(1);
        $portrait = BioPhoto::orderBy('display_order')->first();
        $social = [
            'instagram' => config('services.instagram.url') ?? env('SOCIAL_INSTAGRAM_URL'),
            'tiktok' => config('services.tiktok.url') ?? env('SOCIAL_TIKTOK_URL'),
        ];
        return view('contact.index', [
            'admin' => $admin,
            'portrait' => $portrait,
            'social' => $social,
        ]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $admin = User::find(1);
        $toEmail = $admin?->email ?: config('mail.from.address');

        if ($toEmail) {
            Mail::to($toEmail)->send(new ContactMessage($data));
        }

        return back()->with('success', 'Votre message a été envoyé. Merci !');
    }
}
