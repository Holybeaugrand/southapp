<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminGroupController extends Controller
{
    /* ===========================
     *  GROUPS CRUD
     * =========================== */

    public function index(Request $request)
    {
        $query = Group::query()->with('category')->latest();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        $groups = $query->paginate(20)->withQueryString();
        $counts = [
            'all' => Group::count(),
            'active' => Group::where('status', 'active')->count(),
            'inactive' => Group::where('status', 'inactive')->count(),
        ];

        return view('admin.groups.index', compact('groups', 'counts'));
    }

    public function create()
    {
        $categories = GroupCategory::active()->ordered()->get();
        return view('admin.groups.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string',
            'group_category_id' => 'required|exists:group_categories,id',
            'location' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'contact_name' => 'nullable|string|max:100',
            'members_count' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(5);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('groups/covers', 'public');
            $data['cover_image'] = $path;
        }

        Group::create($data);

        return redirect()->route('admin.groups.index')->with('success', 'Group created successfully.');
    }

    public function edit(Group $group)
    {
        $categories = GroupCategory::active()->ordered()->get();
        return view('admin.groups.edit', compact('group', 'categories'));
    }

    public function update(Request $request, Group $group)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string',
            'group_category_id' => 'required|exists:group_categories,id',
            'location' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'contact_name' => 'nullable|string|max:100',
            'members_count' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($group->cover_image) {
                Storage::disk('public')->delete($group->cover_image);
            }
            $path = $request->file('cover_image')->store('groups/covers', 'public');
            $data['cover_image'] = $path;
        }

        $group->update($data);

        return redirect()->route('admin.groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        if ($group->cover_image) {
            Storage::disk('public')->delete($group->cover_image);
        }
        $group->delete();
        return back()->with('success', 'Group deleted.');
    }

    public function toggleStatus(Group $group)
    {
        $group->update(['status' => $group->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success', 'Status updated.');
    }

    /* ===========================
     *  CATEGORIES
     * =========================== */

    public function categories()
    {
        $categories = GroupCategory::ordered()->get();
        return view('admin.groups.categories', compact('categories'));
    }

    public function seedCategories()
    {
        foreach (GroupCategory::defaultCategories() as $cat) {
            GroupCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
        return back()->with('success', 'Default categories seeded.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'required|string|max:80',
            'description' => 'nullable|string',
        ]);
        $data['slug'] = Str::slug($data['name']);
        GroupCategory::create($data);
        return back()->with('success', 'Category created.');
    }

    public function destroyCategory(GroupCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
