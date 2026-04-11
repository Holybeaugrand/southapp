<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => [
                'app_name' => config('app.name'),
                'app_locale' => config('app.locale'),
                'theme_color' => '#0F8B8D',
                'pwa_enabled' => true,
            ],
            'summary' => [
                'categories' => Category::query()->count(),
                'cities' => City::query()->count(),
                'banners' => Banner::query()->count(),
                'users' => User::query()->count(),
                'listings' => Listing::query()->count(),
            ],
        ]);
    }
}
