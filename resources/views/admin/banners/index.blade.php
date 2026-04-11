@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <section class="admin-form-card">
                <x-section-heading title="Add banner" subtitle="Update homepage messaging and CTAs." />
                <form method="POST" action="{{ route('admin.banners.store') }}" class="row g-3">
                    @csrf
                    <div class="col-12"><input type="text" name="title" class="form-control" placeholder="Title"></div>
                    <div class="col-12"><input type="text" name="subtitle" class="form-control" placeholder="Subtitle"></div>
                    <div class="col-12"><input type="text" name="badge" class="form-control" placeholder="Badge"></div>
                    <div class="col-12"><input type="text" name="cta_label" class="form-control" placeholder="CTA label"></div>
                    <div class="col-12"><input type="text" name="cta_url" class="form-control" placeholder="CTA URL"></div>
                    <div class="col-12"><button type="submit" class="btn btn-premium">Create banner</button></div>
                </form>
            </section>
        </div>
        <div class="col-lg-8">
            <section class="admin-table-card">
                <x-section-heading title="Homepage banners" subtitle="Current banner inventory." />
                <div class="d-grid gap-3">
                    @foreach($banners as $banner)
                        <article class="surface-card p-4">
                            <strong>{{ $banner->title }}</strong>
                            <p class="meta-copy mt-2">{{ $banner->subtitle }}</p>
                            <div class="detail-meta mt-3">
                                <span><i class="bi bi-flag"></i>{{ $banner->badge ?: 'No badge' }}</span>
                                <span><i class="bi bi-link-45deg"></i>{{ $banner->cta_url ?: 'No CTA URL' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
