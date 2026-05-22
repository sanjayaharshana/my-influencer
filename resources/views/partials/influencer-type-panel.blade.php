<section class="up-influencer-type-panel" aria-labelledby="upInflTypePanelTitle">
    <div class="up-influencer-type-panel-kicker" role="status">
        <span class="up-influencer-type-panel-kicker-icon" aria-hidden="true">
            <i class="fa-solid fa-bolt"></i>
        </span>
        <span class="up-influencer-type-panel-kicker-text">Add your creator types</span>
    </div>
    <div class="up-influencer-type-panel-inner">
        <h2 id="upInflTypePanelTitle" class="up-influencer-type-panel-title">Choose your niches</h2>
        <p class="up-influencer-type-panel-lead">
            Select every category that fits you (for example Lifestyle, Food, Fashion, Travel — you can pick several).
        </p>
        <form method="POST" action="{{ route('portal.influencer-niches.update') }}" class="up-influencer-type-panel-form">
            @csrf
            @method('PATCH')
            @include('partials.influencer-niche-types-fields', [
                'selected' => old('influencer_niche_types', auth()->user()->influencer_niche_types ?? []),
                'errorBag' => 'influencerNiches',
                'nicheInstanceId' => 'panel',
            ])
            <div class="up-influencer-type-panel-actions">
                <button type="submit" class="btn btn-gold">Save creator types</button>
            </div>
        </form>
    </div>
</section>
