@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <x-empty-state title="You are offline" message="The marketplace shell is still available, but fresh listings need an internet connection." icon="wifi-off" action-label="Back home" :action-url="route('home')" />
@endsection
