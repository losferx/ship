<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    public function uploadPassport(Request $request)
    {
        $request->validate([
            'passport' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = Auth::user();

        if ($user->passport_path) {
            Storage::disk('local')->delete($user->passport_path);
        }

        $path = $request->file('passport')->store('passports', 'local');

        $user->passport_path = $path;
        $user->documentation_status = 'pending';
        $user->save();

        return response()->json(['message' => 'Passport uploaded successfully.']);
    }
}
