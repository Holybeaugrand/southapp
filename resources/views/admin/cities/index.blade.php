@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <section class="admin-form-card">
                <x-section-heading title="Add city" subtitle="Keep location filters fresh and organized." />
                <form method="POST" action="{{ route('admin.cities.store') }}" class="row g-3">
                    @csrf
                    <div class="col-12"><input type="text" name="name" class="form-control" placeholder="City name"></div>
                    <div class="col-12"><input type="text" name="province" class="form-control" placeholder="Province"></div>
                    <div class="col-12"><button type="submit" class="btn btn-premium">Add city</button></div>
                </form>
            </section>
        </div>
        <div class="col-lg-8">
            <section class="admin-table-card">
                <x-section-heading title="Manage cities" subtitle="Featured locations and listing coverage." />
                <div class="d-grid gap-3">
                    @foreach($cities as $city)
                        <article class="surface-card p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $city->name }}</strong>
                                <p class="meta-copy mt-2">{{ $city->province }}</p>
                            </div>
                            <span class="status-pill">{{ $city->listings_count }} listings</span>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
