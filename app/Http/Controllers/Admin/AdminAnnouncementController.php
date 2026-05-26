<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('user')
            ->latest('published_at')
            ->paginate(20);

        $stats = [
            'total' => Announcement::count(),
            'active' => Announcement::active()->count(),
            'pinned' => Announcement::where('is_pinned', true)->count(),
            'scheduled' => Announcement::where('published_at', '>', now())->count(),
        ];

        return view('admin.announcements.index', compact('announcements', 'stats'));
    }

    public function create()
    {
        $types = ['general', 'update', 'alert', 'promotion', 'event'];
        $colors = ['primary', 'success', 'warning', 'danger', 'info'];

        return view('admin.announcements.create', compact('types', 'colors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'type' => ['required', 'in:general,update,alert,promotion,event'],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['required', 'in:primary,success,warning,danger,info'],
            'image' => ['nullable', 'image', 'max:2048'],
            'action_text' => ['nullable', 'string', 'max:50'],
            'action_url' => ['nullable', 'string', 'max:255'],
            'is_pinned' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        $data['user_id'] = auth()->id();
        $data['is_active'] = true;
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement)
    {
        $types = ['general', 'update', 'alert', 'promotion', 'event'];
        $colors = ['primary', 'success', 'warning', 'danger', 'info'];

        return view('admin.announcements.edit', compact('announcement', 'types', 'colors'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'type' => ['required', 'in:general,update,alert,promotion,event'],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['required', 'in:primary,success,warning,danger,info'],
            'image' => ['nullable', 'image', 'max:2048'],
            'action_text' => ['nullable', 'string', 'max:50'],
            'action_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'is_pinned' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    public function toggleActive(Announcement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);
        return back()->with('success', 'Announcement status updated.');
    }

    public function togglePinned(Announcement $announcement)
    {
        $announcement->update(['is_pinned' => !$announcement->is_pinned]);
        return back()->with('success', 'Announcement pin status updated.');
    }
}
