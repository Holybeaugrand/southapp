<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('subcategories', 'listings')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
        ]);

        Category::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'icon'       => $request->icon,
            'sort_order' => Category::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Category created.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
        ]);

        return back()->with('success', 'Category updated.');
    }

    public function toggleActive(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('success', 'Category status updated.');
    }

    public function toggleService(Category $category)
    {
        $category->update(['is_service' => !$category->is_service]);
        $label = $category->is_service ? 'marked as Service category' : 'unmarked as Service category';
        return back()->with('success', "Category {$label}.");
    }

    public function seedServiceSubcategories(Category $category)
    {
        if (! $category->is_service) {
            return back()->with('error', 'This category is not marked as a Service category.');
        }

        $serviceSubcategories = [
            'Home & Repairs'     => ['Plumbing','Electrical','Home Repairs','Carpentry','Painting','Tiling','Roofing','Plastering','Waterproofing','Pest Control'],
            'Cleaning'           => ['House Cleaning','Office Cleaning','Carpet Cleaning','Window Cleaning','Pool Cleaning','Garden Services','Waste Removal'],
            'Construction'       => ['Construction','Bricklaying','Concreting','Fencing','Paving','Interior Design','Architecture'],
            'IT & Technology'    => ['IT Support','Web Development','App Development','Graphic Design','Social Media Management','SEO Services','Cybersecurity','Data Recovery'],
            'Business Services'  => ['Accounting','Legal Services','Marketing','Business Consulting','HR Consulting','Translation','Virtual Assistant'],
            'Education'          => ['Tutoring','Language Coaching','Music Lessons','Arts & Crafts','Online Courses','Life Coaching'],
            'Health & Wellness'  => ['Personal Training','Fitness Coaching','Yoga Instruction','Massage Therapy','Nutritionist','Wellness Coaching','Physiotherapy'],
            'Beauty'             => ['Hair Styling','Nail Art','Makeup Artist','Lash Extensions','Skincare','Eyebrow Threading','Waxing'],
            'Creative Services'  => ['Photography','Videography','Graphic Design','Music Production','Voice Over','Animation','Copywriting'],
            'Events'             => ['Event Planning','DJ Services','Wedding Coordination','Catering','Décor','Sound & Lighting','MC Services'],
            'Transportation'     => ['Delivery Services','Courier','Moving Services','Airport Transfers','Chauffeur','Towing'],
            'Automotive'         => ['Panel Beating','Car Servicing','Auto Electrical','Detailing','Tyre Fitting','Windscreen Repair'],
        ];

        $allSubs = collect($serviceSubcategories)->flatten()->unique()->sort()->values();

        $maxOrder = $category->subcategories()->max('sort_order') ?? 0;
        $added = 0;

        foreach ($allSubs as $i => $name) {
            $exists = $category->subcategories()
                ->where('name', $name)
                ->exists();
            if (! $exists) {
                Subcategory::create([
                    'category_id' => $category->id,
                    'name'        => $name,
                    'slug'        => Str::slug($name) . '-' . $category->id,
                    'sort_order'  => $maxOrder + $i + 1,
                    'is_active'   => true,
                ]);
                $added++;
            }
        }

        return back()->with('success', "{$added} service subcategories added to \"{$category->name}\".");
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
