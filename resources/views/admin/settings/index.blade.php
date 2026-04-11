@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-table-card">
        <x-section-heading title="App settings" subtitle="A lightweight operations overview for the marketplace shell." />

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <h3>Environment summary</h3>
                    <div class="d-grid gap-3 mt-3">
                        @foreach($settings as $label => $value)
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">{{ str($label)->headline() }}</span>
                                <strong>{{ is_bool($value) ? ($value ? 'Enabled' : 'Disabled') : $value }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <h3>Marketplace summary</h3>
                    <div class="d-grid gap-3 mt-3">
                        @foreach($summary as $label => $value)
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">{{ str($label)->headline() }}</span>
                                <strong>{{ $value }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
