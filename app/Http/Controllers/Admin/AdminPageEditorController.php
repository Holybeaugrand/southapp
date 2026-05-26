<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPageEditorController extends Controller
{
    public function index(Request $request)
    {
        $activeSection = $request->get('section', 'hero');
        $sections = SiteContent::sections();

        if (empty($sections)) {
            return view('admin.page-editor.index', [
                'sections'      => [],
                'activeSection' => $activeSection,
                'contents'      => collect(),
                'sectionMeta'   => $this->sectionMeta(),
            ]);
        }

        if (! in_array($activeSection, $sections)) {
            $activeSection = $sections[0];
        }

        $contents = SiteContent::section($activeSection)->orderBy('sort_order')->get();

        return view('admin.page-editor.index', [
            'sections'      => $sections,
            'activeSection' => $activeSection,
            'contents'      => $contents,
            'sectionMeta'   => $this->sectionMeta(),
        ]);
    }

    public function saveDraft(Request $request)
    {
        $request->validate([
            'items'       => 'required|array',
            'items.*.id'  => 'required|exists:site_contents,id',
            'items.*.val' => 'nullable|string',
        ]);

        foreach ($request->items as $item) {
            $content = SiteContent::find($item['id']);
            $content->saveDraft($item['val'] ?? '');
        }

        return back()->with('success', 'Draft saved successfully.');
    }

    public function publish(Request $request)
    {
        $request->validate([
            'items'       => 'required|array',
            'items.*.id'  => 'required|exists:site_contents,id',
            'items.*.val' => 'nullable|string',
        ]);

        foreach ($request->items as $item) {
            $content = SiteContent::find($item['id']);
            $content->update(['draft_value' => $item['val'] ?? '']);
            $content->publish(auth()->id(), 'Published via Page Editor');
        }

        return back()->with('success', 'Changes published successfully!');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'content_id' => 'required|exists:site_contents,id',
            'image'      => 'required|image|mimes:png,jpg,jpeg,svg,ico,gif,webp|max:5120',
        ]);

        $content = SiteContent::findOrFail($request->content_id);
        $path = $request->file('image')->store('site-content', 'public');

        // Delete old file if it exists in storage
        if ($content->value && Str::startsWith($content->value, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $content->value);
            Storage::disk('public')->delete($oldPath);
        }

        $content->update([
            'draft_value' => '/storage/' . $path,
        ]);
        $content->publish(auth()->id(), 'Image uploaded');

        return back()->with('success', 'Image uploaded.');
    }

    public function removeImage(Request $request)
    {
        $request->validate([
            'content_id' => 'required|exists:site_contents,id',
        ]);

        $content = SiteContent::findOrFail($request->content_id);

        if ($content->value && Str::startsWith($content->value, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $content->value));
        }

        $content->update(['draft_value' => '']);
        $content->publish(auth()->id(), 'Image removed');

        return back()->with('success', 'Image removed.');
    }

    public function history(SiteContent $content)
    {
        $versions = $content->versions()->with('changedByUser')->take(30)->get();
        return view('admin.page-editor.history', compact('content', 'versions'));
    }

    public function rollback(Request $request, SiteContent $content)
    {
        $request->validate(['version_id' => 'required|exists:site_content_versions,id']);
        $content->rollback($request->version_id, auth()->id());

        return redirect()->route('admin.page-editor.index', ['section' => $content->section])
            ->with('success', "Rolled back \"{$content->label}\" successfully.");
    }

    public function resetToDefault(SiteContent $content)
    {
        $content->resetToDefault(auth()->id());
        return back()->with('success', "\"{$content->label}\" reset to default.");
    }

    public function seed()
    {
        $created = 0;
        foreach (SiteContent::defaultContents() as $item) {
            if (! SiteContent::where('key', $item['key'])->exists()) {
                $item['default_value'] = $item['value'];
                if (isset($item['meta'])) {
                    $item['meta'] = json_encode($item['meta']);
                }
                SiteContent::create($item);
                $created++;
            }
        }

        return back()->with('success', "{$created} content block(s) seeded.");
    }

    public function preview(Request $request)
    {
        // Return JSON of draft values for live preview
        $section = $request->get('section');
        $contents = SiteContent::section($section)->orderBy('sort_order')->get();

        $data = [];
        foreach ($contents as $c) {
            $data[$c->key] = $c->draft_value ?? $c->value;
        }

        return response()->json($data);
    }

    public function addBlock(Request $request)
    {
        $data = $request->validate([
            'key'     => 'required|string|max:100|unique:site_contents,key',
            'section' => 'required|string|max:60',
            'label'   => 'required|string|max:150',
            'type'    => 'required|in:text,textarea,html,image,color,url,json',
            'value'   => 'nullable|string',
        ]);

        $data['default_value'] = $data['value'] ?? '';
        $data['sort_order'] = SiteContent::where('section', $data['section'])->max('sort_order') + 1;

        SiteContent::create($data);

        return redirect()->route('admin.page-editor.index', ['section' => $data['section']])
            ->with('success', 'Content block added.');
    }

    public function destroyBlock(SiteContent $content)
    {
        $section = $content->section;
        $content->delete();
        SiteContent::clearCache();

        return redirect()->route('admin.page-editor.index', ['section' => $section])
            ->with('success', 'Content block deleted.');
    }

    /* ---- Private ---- */

    private function sectionMeta(): array
    {
        return [
            'branding' => ['label' => 'Branding & Identity', 'icon' => 'bi-palette', 'desc' => 'Logos, colors, site name, and visual identity'],
            'hero'     => ['label' => 'Hero Section', 'icon' => 'bi-image', 'desc' => 'Homepage hero banner, title, and call-to-action'],
            'cta'      => ['label' => 'CTA Banner', 'icon' => 'bi-megaphone', 'desc' => 'Call-to-action banner shown on the homepage'],
            'trust'    => ['label' => 'Trust Section', 'icon' => 'bi-shield-check', 'desc' => 'Trust badges shown on the homepage'],
            'pages'    => ['label' => 'Static Pages', 'icon' => 'bi-file-earmark-text', 'desc' => 'About, contact, and other page content'],
        ];
    }
}
