<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $featured = Collection::published()
            ->with(['user', 'category'])
            ->withCount(['entries', 'reviews'])
            ->latest('quality_score')
            ->take(6)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Collection::published()
                ->with(['user', 'category'])
                ->withCount(['entries', 'reviews'])
                ->latest()
                ->take(6)
                ->get();
        }

        $query = Collection::published()
            ->with(['user', 'category'])
            ->withCount(['entries', 'reviews'])
            ->withAvg('reviews', 'rating');

        if ($slug = $request->query('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $slug));
        }

        if ($search = $request->query('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $sort = $request->query('sort', 'popular');

        match ($sort) {
            'newest' => $query->latest(),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            'price' => $query->orderBy('price'),
            default => $query->orderByDesc('entries_count'),
        };

        $collections = $query->paginate(9)->withQueryString();

        return view('marketplace.index', compact('categories', 'featured', 'collections', 'sort', 'search', 'slug'));
    }

    public function show(Collection $collection)
    {
        abort_unless($collection->status === 'published' || $collection->user_id === Auth::id(), 404);

        $collection->load(['user.verification', 'category', 'questions', 'reviews.user'])
            ->loadCount(['entries', 'reviews']);

        $samples = $collection->entries()->orderBy('id')->take(4)->get();

        $preview = [
            'raw' => $samples->pluck('raw_data')->filter()->values(),
            'clean1' => $samples->pluck('clean1_data')->filter()->values(),
            'clean2' => $samples->pluck('clean2_data')->filter()->values(),
        ];

        $user = Auth::user();
        $purchased = $collection->purchasedBy($user);
        $owns = $collection->user_id === $user?->id;
        $canReview = $purchased && ! $collection->reviews()->where('user_id', $user?->id)->exists();

        return view('marketplace.show', compact('collection', 'preview', 'purchased', 'owns', 'canReview'));
    }
}
