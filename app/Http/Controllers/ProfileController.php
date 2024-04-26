<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\Logger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Display the login view.
     */
    public function index(): Response
    {
        return Inertia::render('Profile/Index');
    }

    /**
     * Update Dark Mode
     */
    public function darkMode(): void
    {
        $user = User::find(Auth::user()->id);
        $user->dark_mode = !$user->dark_mode;
        $user->save();
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        if ($request->hasFile('file')) {
            
            if ($request->user()->photo) {
                Storage::disk('s3')->delete("profile/{$request->user()->id}/{$request->user()->photo}");
            }

            $file = $request->file('file');

            $file_name = time() . rand(10, 10) . '.' . $file->extension();
            $file_path = "/profile/{$request->user()->id}/{$file_name}";

            $image = Image::make($file->getRealPath());
            $image->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
            });

            Storage::disk('s3')->put($file_path, $image->stream()->__toString());
            $request->merge(['photo' => $file_name]);
        }
        
        $request->user()->fill($request->all());

        $request->user()->save();

        Logger::info(
            "Dados atualizados!",
            ['request' => $request->all(), 'data' => $request->user(), 'status' => 201]
        );

        return redirect()->back()->with('message', 'Dados atualizados!');
    }

    /**
     * Delete the user's profile photo
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->photo) {
            Storage::disk('s3')->delete("profile/{$user->id}/$user->photo");
            $user->photo = null;
            $user->save();
        }
        
        Logger::info(
            "Foto removida com sucesso.",
            ['request' => $request->all(), 'data' => $request->user(), 'status' => 201]
        );

        return redirect()->back()->with([
            'message' => 'Foto removida com sucesso.'
        ]);
    }
}
