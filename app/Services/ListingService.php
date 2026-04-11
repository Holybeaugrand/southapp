<?php

namespace App\Services;

use App\Models\Listing;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingService
{
    public function create(User $user, array $validated): Listing
    {
        return DB::transaction(function () use ($user, $validated): Listing {
            $listing = $user->listings()->create($this->preparePayload($user, $validated));

            $this->syncImages(
                $listing,
                $validated['images'] ?? [],
                (int) ($validated['cover_image_index'] ?? 0),
            );

            Notification::query()->create([
                'user_id' => $user->id,
                'type' => 'listing',
                'title' => 'Listing submitted',
                'body' => 'Your listing is now waiting for moderation.',
                'action_url' => route('account.listings.index'),
            ]);

            return $listing->load(['category', 'city', 'images']);
        });
    }

    public function update(Listing $listing, array $validated): Listing
    {
        return DB::transaction(function () use ($listing, $validated): Listing {
            $listing->update($this->preparePayload($listing->user, $validated, $listing));

            if (! empty($validated['images'])) {
                $this->syncImages(
                    $listing,
                    $validated['images'],
                    (int) ($validated['cover_image_index'] ?? 0),
                    true,
                );
            } elseif (! empty($validated['existing_cover_image_id'])) {
                $listing->images()->update(['is_cover' => false]);
                $listing->images()->whereKey($validated['existing_cover_image_id'])->update(['is_cover' => true]);
                $listing->update([
                    'cover_image_path' => $listing->images()->whereKey($validated['existing_cover_image_id'])->value('path'),
                ]);
            }

            return $listing->load(['category', 'city', 'images']);
        });
    }

    public function markAsSold(Listing $listing): Listing
    {
        $listing->update([
            'status' => 'sold',
            'last_refreshed_at' => now(),
        ]);

        Notification::query()->create([
            'user_id' => $listing->user_id,
            'type' => 'listing',
            'title' => 'Listing marked as sold',
            'body' => $listing->title.' has been moved to your sold items.',
            'action_url' => route('account.listings.index'),
        ]);

        return $listing->refresh();
    }

    protected function preparePayload(User $user, array $validated, ?Listing $listing = null): array
    {
        $profile = $user->sellerProfile;
        $status = Arr::get($validated, 'submission_action') === 'draft'
            ? 'draft'
            : ($listing?->status === 'published' ? 'published' : 'pending');

        return [
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'city_id' => $validated['city_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title'], $listing?->id),
            'description' => $validated['description'],
            'price' => $validated['price'] ?? null,
            'is_price_negotiable' => (bool) ($validated['is_price_negotiable'] ?? false),
            'condition' => $validated['condition'],
            'status' => $status,
            'allow_whatsapp' => (bool) ($validated['allow_whatsapp'] ?? false),
            'allow_call' => (bool) ($validated['allow_call'] ?? false),
            'allow_inquiry' => (bool) ($validated['allow_inquiry'] ?? false),
            'whatsapp_number' => $validated['whatsapp_number'] ?? $profile?->whatsapp_number ?? $user->whatsapp_number,
            'phone_number' => $validated['phone_number'] ?? $profile?->phone_number ?? $user->phone_number,
            'preferred_contact_method' => $validated['preferred_contact_method'] ?? 'whatsapp',
            'published_at' => $status === 'published' ? ($listing?->published_at ?? now()) : null,
            'last_refreshed_at' => now(),
        ];
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    protected function syncImages(Listing $listing, array $images, int $coverIndex = 0, bool $replace = false): void
    {
        if ($replace && $listing->images()->exists()) {
            Storage::disk('public')->delete($listing->images()->pluck('path')->all());
            $listing->images()->delete();
        }

        foreach ($images as $index => $image) {
            $path = $image->store('listings', 'public');

            $listing->images()->create([
                'path' => $path,
                'alt_text' => $listing->title,
                'sort_order' => $index + 1,
                'is_cover' => $index === $coverIndex,
                'filesize_kb' => (int) round($image->getSize() / 1024),
            ]);

            if ($index === $coverIndex) {
                $listing->update(['cover_image_path' => $path]);
            }
        }

        if (! $listing->cover_image_path) {
            $listing->update(['cover_image_path' => $listing->images()->value('path')]);
        }
    }

    protected function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Listing::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
