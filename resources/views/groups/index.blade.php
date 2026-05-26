@extends('layouts.app')
@section('title', 'Community Groups')

@section('content')
<div class="sa-page sa-page-wide py-3">

    {{-- Header --}}
    <div class="sa-biz-header mb-4">
        <div class="sa-biz-header-content">
            <h1><i class="bi bi-people"></i> Community Groups</h1>
            <p>Connect with groups, social circles, and special interest communities</p>
        </div>
    </div>

    {{-- Category Pills --}}
    @if($categories->count())
        <div class="sa-scroll-row mb-3" style="gap:0.5rem;">
            <a href="{{ route('groups.index', request()->except(['category', 'page'])) }}"
               class="sa-chip {{ !request('category') ? 'active' : '' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('groups.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->id])) }}"
                   class="sa-chip {{ request('category') == $cat->id ? 'active' : '' }}">
                    <i class="bi {{ $cat->icon }}"></i> {{ $cat->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Search & Filters --}}
    <form action="{{ route('groups.index') }}" method="GET" class="sa-biz-filters mb-4">
        <div class="sa-biz-search">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search groups..." class="sa-input">
        </div>
        <select name="sort" class="sa-input sa-biz-filter-select" onchange="this.form.submit()">
            <option value="newest"  {{ $sort === 'newest'  ? 'selected' : '' }}>Newest</option>
            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Members</option>
            <option value="name"    {{ $sort === 'name'    ? 'selected' : '' }}>A–Z</option>
        </select>
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
    </form>

    {{-- Featured Groups --}}
    @if($featured->count() && !request('q') && !request('category'))
        <div class="mb-section">
            <div class="sa-section-header">
                <h2><i class="bi bi-star-fill" style="color:#F5A623;font-size:0.875rem;"></i> Featured</h2>
            </div>
            <div class="sa-scroll-row">
                @foreach($featured as $group)
                    <div style="width:260px;flex-shrink:0;">
                        @include('groups._card', ['group' => $group])
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Results --}}
    @if($groups->count())
        <div class="sa-biz-grid">
            @foreach($groups as $group)
                @include('groups._card', ['group' => $group])
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4 sa-pagination">
            {{ $groups->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <div class="sa-empty">
            <i class="bi bi-people"></i>
            <h3>No groups found</h3>
            <p>Try adjusting your search or filters.</p>
        </div>
    @endif

</div>
@endsection
