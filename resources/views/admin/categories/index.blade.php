@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <section class="admin-form-card">
                <x-section-heading title="Add category" subtitle="Create a category and optional subcategories." />
                <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-3">
                    @csrf
                    <div class="col-12"><input type="text" name="name" class="form-control" placeholder="Category name"></div>
                    <div class="col-12"><input type="text" name="icon" class="form-control" placeholder="Bootstrap icon name"></div>
                    <div class="col-12"><input type="text" name="accent_color" class="form-control" placeholder="Accent color hex"></div>
                    <div class="col-12"><textarea name="subcategories" rows="4" class="form-control" placeholder="Subcategories, comma separated"></textarea></div>
                    <div class="col-12"><button type="submit" class="btn btn-premium">Create category</button></div>
                </form>
            </section>
        </div>
        <div class="col-lg-8">
            <section class="admin-table-card">
                <x-section-heading title="Manage categories" subtitle="Current category and subcategory structure." />
                <div class="d-grid gap-3">
                    @foreach($categories as $category)
                        <article class="surface-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <strong>{{ $category->name }}</strong>
                                    <p class="meta-copy mt-2">{{ $category->description }}</p>
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        @foreach($category->subcategories as $subcategory)
                                            <span class="category-chip">{{ $subcategory->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <span class="status-pill">{{ $category->listings_count }} listings</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
