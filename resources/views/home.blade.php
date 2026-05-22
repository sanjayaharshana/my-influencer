@extends('layouts.app')

@section('content')
    <section class="hero hero-premium hero-fashion">
        <div class="hero-glow"></div>
        <div class="container hero-grid">
            <div class="reveal">
                <p class="eyebrow">MyInfluence Elite Network</p>
                <h1>Where celebrities and top creators meet premium brands.</h1>
                <p class="lead">
                    A luxury campaign platform for TikTok, Facebook, YouTube, and Instagram collaborations.
                    Discover talent, host client meetings, and launch beautiful creator campaigns faster.
                </p>
                <div class="platform-tags">
                    <span>TikTok</span>
                    <span>Facebook</span>
                    <span>YouTube</span>
                    <span>Instagram</span>
                </div>
                <div class="cta-row">
                    <a class="btn btn-gold" href="{{ url('/portal') }}">Enter Client Portal</a>
                    <a class="btn btn-outline" href="{{ url('/meetings') }}">Book Meeting</a>
                </div>
            </div>

            <div class="hero-shuffle reveal" aria-label="Creator image collection">
                <div class="hero-bg-gallery" aria-hidden="true">
                    <img class="bg-thumb sm left-top" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=700&q=80" alt="">
                    <img class="bg-thumb md right-top" src="https://images.unsplash.com/photo-1542206395-9feb3edaa68d?auto=format&fit=crop&w=900&q=80" alt="">
                    <img class="bg-thumb lg left-bottom" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1000&q=80" alt="">
                    <img class="bg-thumb sm right-bottom" src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=700&q=80" alt="">
                </div>
                <div class="shuffle-stage">
                    <figure class="shuffle-card">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1400&q=80" alt="Creators planning campaign content">
                    </figure>
                    <figure class="shuffle-card">
                        <img src="https://images.unsplash.com/photo-1541534401786-2077eed87a72?auto=format&fit=crop&w=1200&q=80" alt="Creator recording a short video">
                    </figure>
                    <figure class="shuffle-card">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=1200&q=80" alt="Creator portrait for brand campaign">
                    </figure>
                    <figure class="shuffle-card">
                        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=1200&q=80" alt="Lifestyle creator campaign look">
                    </figure>
                    <figure class="shuffle-card">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1200&q=80" alt="Social media celebrity profile image">
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <section class="section stat-strip-wrap">
        <div class="container">
            <div class="stat-strip reveal">
                <div><strong>124+</strong><span>Active creators</span></div>
                <div><strong>28</strong><span>Live campaigns</span></div>
                <div><strong>16</strong><span>Client meetings this week</span></div>
                <div><strong>94%</strong><span>Brand approval rate</span></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container model-grid">
            <article class="model-card reveal">
                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=1200&q=80" alt="Creator portfolio image">
                <div class="model-meta">
                    <h3>Beauty and Lifestyle Creator</h3>
                    <p>Audience fit: fashion, lifestyle, and product discovery buyers.</p>
                </div>
            </article>
            <article class="model-card reveal">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1200&q=80" alt="Lifestyle influencer creative shoot">
                <div class="model-meta">
                    <h3>Lifestyle Creator</h3>
                    <p>High-performing short videos for TikTok and Reels.</p>
                </div>
            </article>
            <article class="model-card reveal">
                <img src="https://images.unsplash.com/photo-1504593811423-6dd665756598?auto=format&fit=crop&w=1200&q=80" alt="Celebrity influencer photoshoot">
                <div class="model-meta">
                    <h3>Celebrity Talent</h3>
                    <p>Premium brand partnerships with luxury positioning.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="section section-banner">
        <div class="container reveal">
            <div class="campaign-banner">
                <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80" alt="Campaign hero banner with creator team">
                <div class="campaign-overlay">
                    <p class="eyebrow">Featured Campaign</p>
                    <h2>3.2M views in 9 days</h2>
                    <p>Skincare launch with two creators across TikTok and YouTube Shorts.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about-us" class="section">
        <div class="container spotlight-wrap reveal">
            <div class="spotlight-bg" aria-hidden="true">
                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=700&q=80" alt="">
                <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=700&q=80" alt="">
            </div>
            <div class="spotlight-head">
                <p class="eyebrow">Why Brands Choose MyInfluence</p>
                <h2>High-impact collaborations with celebrity-level execution</h2>
                <p>
                    A premium platform experience that helps brands confidently invest in creators
                    and launch campaigns faster.
                </p>
            </div>

            <div class="spotlight-grid">
                <article class="spot-card animated-card">
                    <img class="spot-photo" src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80" alt="Creator campaign profile">
                    <span class="spot-icon">01</span>
                    <h3>Verified Talent Quality</h3>
                    <p>Every creator profile includes audience quality and performance signals.</p>
                </article>
                <article class="spot-card animated-card">
                    <img class="spot-photo" src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=900&q=80" alt="Team and client discussion">
                    <span class="spot-icon">02</span>
                    <h3>Faster Client Decisions</h3>
                    <p>Meeting notes, deck links, and approvals stay in one clear workflow.</p>
                </article>
                <article class="spot-card animated-card">
                    <img class="spot-photo" src="https://images.unsplash.com/photo-1515168833906-d2a3b82b302a?auto=format&fit=crop&w=900&q=80" alt="Brand campaign visual planning">
                    <span class="spot-icon">03</span>
                    <h3>Premium Brand Presentation</h3>
                    <p>Black and gold visual style delivers a luxury campaign planning experience.</p>
                </article>
            </div>

            <div class="success-banner">
                <div>
                    <strong>Featured Result</strong>
                    <p>Beauty campaign with top creator network reached 3.2M views in 9 days.</p>
                </div>
                <a class="btn btn-gold" href="{{ url('/portal') }}">Start Your Campaign</a>
            </div>
        </div>
    </section>

    <section id="blog" class="section">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Blog</p>
                <h2>Latest from MyInfluence</h2>
                <p>Insights, campaign ideas, and creator growth stories.</p>
            </div>
            <div class="cards-grid reveal">
                <article class="card">
                    <h3>How to Pick the Right Creator for Premium Brands</h3>
                    <p>Simple audience-fit checks that improve campaign ROI before launch.</p>
                </article>
                <article class="card">
                    <h3>5 Ways to Improve Influencer Campaign Conversion</h3>
                    <p>Creative briefing, hooks, timing, and CTA improvements that work.</p>
                </article>
                <article class="card">
                    <h3>Behind a 3.2M View Collaboration</h3>
                    <p>What the brand and creator team did differently in planning week.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="contact-us" class="section">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Contact Us</p>
                <h2>Let's plan your next campaign</h2>
                <p>Share your goals and our team will get back within one business day.</p>
            </div>
            <div class="cards-grid two-col reveal">
                <article class="card">
                    <h3>Email</h3>
                    <p>hello@myinfluence.lk</p>
                </article>
                <article class="card">
                    <h3>Phone</h3>
                    <p>+94 11 234 5678</p>
                </article>
            </div>
            <div class="cta-row reveal">
                <a class="btn btn-gold" href="{{ route('register') }}">Get Started</a>
                <a class="btn btn-outline" href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </section>
@endsection
