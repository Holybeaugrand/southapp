# Community Ads System - Usage Guide

## Overview
The Community Ads System allows you to monetize your platform by selling advertising space to local businesses. It includes a complete admin interface for managing advertisers, creating ads, assigning placements, and tracking performance.

## Features
- ✅ Full advertiser management
- ✅ Multiple ad types (banner, card, sponsored listing, featured business, promotional)
- ✅ Device-specific banner images (desktop, tablet, mobile, universal)
- ✅ Flexible placement system with 10 predefined slots
- ✅ Campaign scheduling with start/end dates
- ✅ Priority-based ad ordering
- ✅ Status management (draft, active, paused, scheduled, expired, archived)
- ✅ Impression and click tracking
- ✅ Responsive, premium design
- ✅ WhatsApp and CTA integration

## Admin Access

### Navigate to Community Ads
1. Login as admin
2. Go to **Admin Panel** → **Community Ads**
3. You'll see three main sections:
   - **Community Ads** - Manage ad campaigns
   - **Advertisers** - Manage business advertisers
   - **Ad Slots** - Manage placement locations

### Creating an Advertiser
1. Go to **Advertisers** → **Add Advertiser**
2. Fill in:
   - Business Name (required)
   - Contact Name
   - Email
   - Phone
   - WhatsApp
   - Address
   - Internal Notes
   - Status (active/inactive/suspended)
3. Click **Create Advertiser**

### Creating an Ad Campaign
1. Go to **Community Ads** → **Create Ad**
2. Fill in ad details:
   - **Ad Title** - Internal name
   - **Campaign Name** - Optional campaign identifier
   - **Headline** - Main headline shown to users
   - **Description** - Promotional text
   - **CTA Text** - Call-to-action button text
   - **CTA URL** - External link
   - **WhatsApp Number** - For WhatsApp CTA
   - **Internal Link** - Link to internal page

3. Upload banner images:
   - **Desktop Banner** (1200x300px recommended)
   - **Tablet Banner** (800x200px recommended)
   - **Mobile Banner** (600x150px recommended)
   - **Universal Banner** (used for all devices if specific ones not provided)

4. Select placements where the ad should appear

5. Configure settings:
   - **Advertiser** - Select from dropdown
   - **Ad Type** - banner, card, sponsored_listing, featured_business, promotional
   - **Priority** - 0-100 (higher shows first)
   - **Status** - draft, active, paused, scheduled

6. Set schedule:
   - **Start Date** - Leave empty to start immediately
   - **End Date** - Leave empty for no expiration

7. Add internal notes (optional)

8. Click **Create Ad**

## Available Ad Slots

The system comes with 10 predefined ad slots:

| Slot Code | Name | Page | Position | Type |
|-----------|------|------|----------|------|
| `home-hero` | Homepage Hero Banner | home | hero | hero |
| `home-featured` | Homepage Featured Sponsor | home | featured | card |
| `home-inline` | Homepage Inline Banner | home | inline | banner |
| `listings-top` | Listings Page Top Banner | listings | top | banner |
| `listings-sidebar` | Listings Sidebar | listings | sidebar | sidebar |
| `listing-detail-inline` | Listing Detail Inline | listing-detail | inline | inline |
| `search-sponsored` | Search Results Sponsored | search | sponsored | sponsored |
| `category-banner` | Category Page Banner | category | top | banner |
| `footer-promo` | Footer Promotional | all | footer | footer |
| `dashboard-widget` | Dashboard Widget | dashboard | widget | card |

## Displaying Ads in Views

Use the `@include` directive with the `community-ad` component:

```blade
{{-- In any Blade view --}}
@include('components.community-ad', ['slot' => 'home-hero'])
```

### Example Placements

**Homepage (home.blade.php):**
```blade
{{-- After hero section --}}
@include('components.community-ad', ['slot' => 'home-hero'])

{{-- After featured listings --}}
@include('components.community-ad', ['slot' => 'home-featured'])

{{-- Between content sections --}}
@include('components.community-ad', ['slot' => 'home-inline'])
```

**Listings Page (listings/index.blade.php):**
```blade
{{-- Top of page --}}
@include('components.community-ad', ['slot' => 'listings-top'])

{{-- In sidebar --}}
@include('components.community-ad', ['slot' => 'listings-sidebar'])
```

**Listing Detail (listings/show.blade.php):**
```blade
{{-- Mid-page --}}
@include('components.community-ad', ['slot' => 'listing-detail-inline'])
```

**Search Results:**
```blade
{{-- Sponsored listings --}}
@include('components.community-ad', ['slot' => 'search-sponsored'])
```

## Ad Types Explained

### 1. Banner Ad
- Full-width banner with image
- Optional overlay with headline, description, CTA
- Best for: Hero sections, top of pages

### 2. Card Ad
- Card-style with image, title, description
- Business name displayed
- CTA button or WhatsApp link
- Best for: Featured sections, grids

### 3. Sponsored Listing
- Highlighted listing with red border
- Sponsored header badge
- Image + content layout
- Best for: Search results, listing pages

### 4. Featured Business
- Similar to card but emphasizes business
- Best for: Business directories

### 5. Promotional
- General promotional content
- Flexible layout
- Best for: Special offers, announcements

## Tracking & Analytics

The system automatically tracks:
- **Impressions** - How many times an ad was viewed
- **Clicks** - How many times users clicked the ad
- **CTR** - Click-through rate (clicks/impressions × 100)

View performance in the admin panel under each ad's details.

## Ad Scheduling

### Immediate Publishing
Leave start date empty - ad goes live immediately when status is "active"

### Scheduled Publishing
Set a future start date - ad will automatically activate at that time

### Automatic Expiration
Set an end date - ad will automatically stop showing after that date

### Manual Control
Use status dropdown to pause/resume ads anytime

## Priority System

Ads with higher priority (0-100) display first when multiple ads are assigned to the same slot.

Example:
- Ad A: Priority 80
- Ad B: Priority 50
- Ad C: Priority 30

Ad A will show first (if rotation is disabled) or have higher weight (if rotation is enabled).

## Best Practices

1. **Use device-specific images** for optimal display across all screens
2. **Set realistic schedules** - don't forget to set end dates for time-limited campaigns
3. **Monitor performance** - check CTR to optimize ad content
4. **Use clear CTAs** - "Learn More", "Shop Now", "Contact Us"
5. **Keep descriptions concise** - 120-150 characters work best
6. **Test placements** - some slots perform better than others
7. **Maintain ad quality** - use high-resolution images
8. **Respect user experience** - don't overload pages with too many ads

## Troubleshooting

### Ad not showing?
- Check status is "active"
- Verify start date is in the past (or empty)
- Verify end date is in the future (or empty)
- Confirm ad is assigned to the slot
- Check advertiser status is "active"
- Ensure at least one banner image is uploaded

### Wrong image displaying?
- Device detection prioritizes: specific device → universal
- Upload device-specific images for better control

### Performance tracking not working?
- Ensure JavaScript is enabled
- Check browser console for errors
- Verify CSRF token is valid

## Future Enhancements

The system is architected to support:
- Advertiser self-service dashboard
- Invoice/billing management
- Advanced analytics and reporting
- A/B testing
- Geo-targeting
- Impression caps
- Frequency capping
- Carousel ads
- Video ads
- Popup campaigns

## Support

For issues or questions, contact the development team or refer to the codebase documentation.
