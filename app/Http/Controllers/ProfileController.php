<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile, posted items, and claim history.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $items = $user->items()
            ->withCount(['claims', 'comments'])
            ->latest()
            ->get();

        $claims = $user->claims()
            ->with('item.user')
            ->latest()
            ->get();

        $view = view()->exists('profile.index') ? 'profile.index' : 'backend.profile.index';

        return view($view, [
            'user' => $user,
            'items' => $items,
            'claims' => $claims,
        ]);
    }

    /**
     * Update the authenticated user's profile and contact information.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Profil berhasil diperbarui.',
                'user' => $user->fresh(),
            ]);
        }

        return redirect()->route('profile.index')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}
