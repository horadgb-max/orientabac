<?php

namespace App\Http\Controllers;

use App\Support\SeriesBac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentProfileController extends Controller
{
    public function edit()
    {
        return view('suivi.profile', ['user' => auth()->user(), 'series' => SeriesBac::supported()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'serie' => ['nullable', 'string', Rule::in(SeriesBac::supported())],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Saisis ton nom et prénom.',
            'serie.in' => 'La série sélectionnée n’est pas reconnue.',
            'photo.image' => 'Le fichier choisi doit être une image.',
            'photo.mimes' => 'Choisis une image JPG, PNG ou WebP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $user = $request->user();
        $user->name = trim($validated['name']);
        $user->serie = $validated['serie'] ?? null;
        $user->save();

        if ($request->hasFile('photo')) {
            $directory = public_path('uploads/profile-photos');
            File::ensureDirectoryExists($directory);
            $photo = $request->file('photo');
            $filename = 'user-'.$user->id.'.'.($photo->guessExtension() ?: 'jpg');
            $photo->move($directory, $filename);

            foreach (File::glob($directory.'/user-'.$user->id.'.*') as $oldPhoto) {
                if (basename($oldPhoto) !== $filename) {
                    File::delete($oldPhoto);
                }
            }
        }

        return redirect()->route('student.profile.edit')->with('success', 'Ton profil a été mis à jour.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le nouveau mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le nouveau mot de passe doit contenir au moins un chiffre.',
        ]);

        $request->user()->forceFill(['password' => Hash::make($validated['password'])])->save();

        return redirect()->route('student.profile.edit')->with('success', 'Ton mot de passe a été changé.');
    }
}
