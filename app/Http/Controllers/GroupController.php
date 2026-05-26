<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupCategory;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /* ===========================
     *  PUBLIC PAGES
     * =========================== */

    public function index(Request $request)
    {
        $query = Group::active()
            ->with('category')
            ->search($request->q);

        if ($request->filled('category')) {
            $query->where('group_category_id', $request->category);
        }

        $sort = $request->get('sort', 'newest');
        $query = match ($sort) {
            'name'     => $query->orderBy('title'),
            'popular'  => $query->orderByDesc('members_count'),
            default    => $query->orderByDesc('sort_order')->latest(),
        };

        $groups = $query->paginate(12)->withQueryString();
        $categories = GroupCategory::active()->ordered()->get();
        $featured = Group::active()->orderByDesc('sort_order')->take(6)->get();

        return view('groups.index', compact('groups', 'categories', 'featured', 'sort'));
    }

    public function show(Group $group)
    {
        if ($group->status !== 'active') {
            abort(404);
        }

        $group->load('category');
        $group->incrementViews();

        $related = Group::active()
            ->where('id', '!=', $group->id)
            ->where('group_category_id', $group->group_category_id)
            ->take(4)
            ->inRandomOrder()
            ->get();

        return view('groups.show', compact('group', 'related'));
    }
}
