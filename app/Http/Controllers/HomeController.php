<?php

namespace App\Http\Controllers;

use App\Models\HomeRating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestRatings = HomeRating::query()
            ->visible()
            ->with('user:id,full_name')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $summary = HomeRating::query()
            ->visible()
            ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        return view('welcome', [
            'latestRatings' => $latestRatings,
            'ratingTotal' => (int) ($summary?->total ?? 0),
            'ratingAverage' => round((float) ($summary?->avg_rating ?? 0), 1),
        ]);
    }

    public function storeRating(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
            'guest_name' => ['nullable', 'string', 'max:100'],
        ]);

        if (! $request->user() && empty($validated['guest_name'])) {
            return back()->withErrors([
                'guest_name' => 'Vui lòng nhập tên để gửi đánh giá.',
            ])->withInput();
        }

        HomeRating::query()->create([
            'user_id' => $request->user()?->id,
            'guest_name' => $request->user() ? null : ($validated['guest_name'] ?? null),
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_visible' => true,
        ]);

        return redirect()->to(route('home').'#home-rating')
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá.');
    }
}
