<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SplashConfig;
use Illuminate\Http\Request;

class AdminSplashController extends Controller
{
    public function builder(Request $request)
    {
        $configs   = SplashConfig::latest()->get();
        $active    = SplashConfig::active();
        $templates = SplashConfig::templates();

        $editing = $request->has('id')
            ? SplashConfig::findOrFail($request->integer('id'))
            : ($active ?? $configs->first());

        return view('admin.splash.builder', compact('configs', 'active', 'templates', 'editing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'config' => 'required|array',
        ]);

        $splash = SplashConfig::create([
            'name'      => $request->input('name'),
            'template'  => $request->input('template'),
            'is_active' => false,
            'version'   => 1,
            'config'    => $request->input('config'),
        ]);

        return response()->json(['success' => true, 'id' => $splash->id]);
    }

    public function update(Request $request, SplashConfig $splashConfig)
    {
        $request->validate([
            'name'   => 'sometimes|string|max:255',
            'config' => 'sometimes|array',
        ]);

        $splashConfig->update([
            'name'    => $request->input('name', $splashConfig->name),
            'config'  => $request->input('config', $splashConfig->config),
            'version' => $splashConfig->version + 1,
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(SplashConfig $splashConfig)
    {
        $splashConfig->delete();
        return response()->json(['success' => true]);
    }

    public function activate(SplashConfig $splashConfig)
    {
        $splashConfig->activate();
        return response()->json(['success' => true]);
    }

    public function deactivate()
    {
        SplashConfig::where('is_active', true)->update(['is_active' => false]);
        return response()->json(['success' => true]);
    }

    public function fromTemplate(Request $request)
    {
        $request->validate(['template' => 'required|string']);
        $templates = SplashConfig::templates();
        $tKey      = $request->input('template');

        if (!isset($templates[$tKey])) {
            return response()->json(['error' => 'Template not found.'], 404);
        }

        $t = $templates[$tKey];

        $splash = SplashConfig::create([
            'name'      => $t['name'] . ' — ' . now()->format('M d'),
            'template'  => $tKey,
            'is_active' => false,
            'version'   => 1,
            'config'    => $t['config'],
        ]);

        return response()->json(['success' => true, 'id' => $splash->id, 'config' => $t['config']]);
    }

    public function uploadAsset(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'asset' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:8192'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error'   => $validator->errors()->first('asset'),
            ], 422);
        }

        $file = $request->file('asset');

        // Sanitise filename — keep alphanumeric, dot, dash, underscore
        $original  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $ext       = strtolower($file->getClientOriginalExtension()) ?: 'png';
        $safe      = preg_replace('/[^a-z0-9_-]/i', '_', $original);
        $safe      = trim($safe, '_') ?: 'logo';
        $filename  = time() . '_' . $safe . '.' . $ext;

        // Ensure destination directory exists
        $dir = storage_path('app/public/splash');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $file->storeAs('splash', $filename, 'public');

        if (!$path) {
            return response()->json([
                'success' => false,
                'error'   => 'File could not be stored. Check storage permissions.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'url'     => '/storage/' . $path,
            'name'    => $file->getClientOriginalName(),
        ]);
    }

    public function pwaData()
    {
        return response()->json([
            'configs'   => SplashConfig::latest()->get(['id','name','is_active','template','version'])->values(),
            'active'    => SplashConfig::active()?->only(['id','name','template']),
            'templates' => collect(SplashConfig::templates())->map(fn($t, $k) => [
                'key'          => $k,
                'name'         => $t['name'],
                'label'        => $t['label'],
                'icon'         => $t['icon'],
                'preview_from' => $t['preview_from'] ?? '#A62C2C',
                'preview_to'   => $t['preview_to']   ?? '#1F1F1F',
            ])->values(),
        ]);
    }
}
