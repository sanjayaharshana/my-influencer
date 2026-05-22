@extends('layouts.userpanel')

@section('title', 'Explore Influencers')

@push('styles')
    @php
        $exploreCssPath = public_path('css/explore-influencers.css');
        $exploreCssVer = is_file($exploreCssPath) ? (string) filemtime($exploreCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/explore-influencers.css') }}?v={{ $exploreCssVer }}">
@endpush

@section('topbar_right')
    @include('partials.explore-topbar-filters', [
        'search' => $search,
        'category' => $category,
        'sort' => $sort,
        'categoryOptions' => $categoryOptions,
        'selectedNicheTypes' => $selectedNicheTypes,
    ])
@endsection

@section('userpanel_content')
    <div class="userpanel-page up-explore up-explore-page">
        <p class="up-explore-count" role="status">
            {{ $influencers->count() }} {{ Str::plural('influencer', $influencers->count()) }} found
        </p>

        @if ($influencers->isEmpty())
            <div class="up-explore-empty">
                <p>No influencers match your filters yet.</p>
                <p class="up-explore-empty-hint">Try clearing filters, or check back when more creators finish their profiles.</p>
            </div>
        @else
            <ul class="up-explore-grid">
                @foreach ($influencers as $influencer)
                    @include('partials.explore-influencer-card', ['influencer' => $influencer])
                @endforeach
            </ul>
        @endif
    </div>
@endsection

@section('help_tips')
    @include('partials.userpanel-help-explore-influencers', [
        'search' => $search,
        'category' => $category,
        'sort' => $sort,
        'categoryOptions' => $categoryOptions,
        'nicheOptions' => $nicheOptions,
        'selectedNicheTypes' => $selectedNicheTypes,
    ])
@endsection
