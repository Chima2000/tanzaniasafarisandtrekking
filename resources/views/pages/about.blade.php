@extends('layouts.aventour')

@section('title', $page?->seo_title ?? 'About Us | Tanzania Safaris and Trekking')
@section('meta_description', $page?->seo_description ?? 'Learn about Tanzania Safaris and Trekking, our local safari and Kilimanjaro team, and how we plan Northern Circuit journeys from Arusha.')
@section('meta_keywords', 'about Tanzania Safaris and Trekking, Tanzania safari company, Kilimanjaro trek operator Arusha, Northern Circuit safari guides')
@section('canonical', route('about'))

@php
    $bodyClass = trim(($bodyClass ?? '').' has-sticky-sidebar');
@endphp

@section('content')
    @php
        $aboutSubtitle = $pageContent['subtitle'] ?? 'Tanzania Safaris and Trekking';
        $aboutHeading = $pageContent['heading'] ?? 'A Local Safari & Kilimanjaro Company Based in Arusha';
        $aboutBody = $pageContent['body'] ?? 'Tanzania Safaris and Trekking is a locally run travel company specializing in Northern Circuit wildlife safaris, Mount Kilimanjaro climbs, day trips, and cultural experiences. From our base in Arusha we plan private and small-group itineraries with clear park days, trusted mountain crews, and practical trip support before you arrive.';
        $featureOneTitle = $pageContent['feature_one_title'] ?? 'Local Planning Desk';
        $featureOneBody = $pageContent['feature_one_body'] ?? 'Itineraries are built around real park logistics, seasonal wildlife movement, and the pace that fits your group.';
        $featureTwoTitle = $pageContent['feature_two_title'] ?? 'Field Teams You Can Trust';
        $featureTwoBody = $pageContent['feature_two_body'] ?? 'Safari guides and Kilimanjaro crews handle the day-to-day details so you can focus on the journey itself.';
        $aboutCta = $pageContent['cta_label'] ?? 'Explore Packages';
        $img = fn (int $index) => $galleryImages[$index] ?? $pageBg;
        $pos = fn (int $index) => $imagePositions[$index] ?? '50% 50%';
        $copy = app(\App\Support\AboutPageContent::class);
        $text = fn (string $key): string => $copy->text($pageContent, $key);
        $media = function (string $key, mixed $fallback) use ($text): string {
            $value = $text($key);

            return $value !== '' ? $value : (string) $fallback;
        };
        $teamMembers = $copy->members($pageContent);
        $offerFallbacks = [1 => 6, 2 => 4, 3 => 5, 4 => 7, 5 => 3];
    @endphp

    @include('partials.aventour.page-title', [
        'title' => $text('banner_title'),
        'bg' => $pageBg,
        'crumbs' => [
            ['label' => $text('banner_title')],
        ],
    ])

    {{-- Company introduction --}}
    <section class="about-section about-company-intro sec-pad-3">
        <div class="auto-container">
            <div class="about-content pb_40">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 image-column">
                        <div class="image-box" data-cms-section="about-main">
                            <div class="image-shape z_1 float-bob-y" style="background-image: url(/aventour/assets/images/shape/shape-51.png);"></div>
                            <figure class="image image-1" data-cms-field="image_1">
                                <img src="{{ $img(0) }}" alt="Tanzania Safaris and Trekking team in the field" style="object-fit: cover; object-position: {{ $pos(0) }};">
                            </figure>
                            <figure class="image image-2" data-cms-field="image_2">
                                <img src="{{ $img(1) }}" alt="Northern Circuit safari landscape" style="object-fit: cover; object-position: {{ $pos(1) }};">
                            </figure>
                            <div class="video-box" data-cms-field="image_3" style="background-image: url('{{ $img(2) }}'); background-position: {{ $pos(2) }}; background-size: cover;">
                                <a href="{{ route('packages.index') }}" aria-label="Browse tour packages"><img src="/aventour/assets/images/icons/icon-27.png" alt=""></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title" data-cms-section="about-main">
                                <div class="sub-title"><i class="flaticon-parachuting"></i><span data-cms-field="subtitle">{{ $aboutSubtitle }}</span></div>
                                <h2 data-cms-field="heading">{{ $aboutHeading }}</h2>
                            </div>
                            <div class="inner-box">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 image-column">
                                        <figure class="image mr_30" data-cms-field="image_4">
                                            <img src="{{ $img(3) }}" alt="Kilimanjaro and safari travel planning" style="object-fit: cover; object-position: {{ $pos(3) }};">
                                        </figure>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 text-column">
                                        <div class="text-box about-company-intro__copy">
                                            <x-rich-text data-cms-field="body" :content="$aboutBody" />
                                            <x-rich-text data-cms-field="body_extra" :content="$pageContent['body_extra'] ?? null" fallback="Whether you are planning a short Ngorongoro day, a classic Serengeti safari, or a multi-day Kilimanjaro route, we keep the process clear: route options, accommodation style, inclusions, and a day-by-day outline before you confirm." />
                                            <a href="{{ route('packages.index') }}" class="theme-btn"><span data-cms-field="cta_label">{{ $aboutCta }}</span><i class="flaticon-arrow"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Planning and field team highlights --}}
    <section class="about-highlights-section pb_90" data-cms-section="about-main">
        <div class="auto-container">
            <div class="about-highlights-grid">
                <article class="about-highlight-card">
                    <div class="about-highlight-card__icon"><img src="/aventour/assets/images/icons/icon-28.png" alt=""></div>
                    <h3 data-cms-field="feature_one_title">{{ $featureOneTitle }}</h3>
                    <x-rich-text data-cms-field="feature_one_body" :content="$featureOneBody" />
                </article>
                <article class="about-highlight-card about-highlight-card--alt">
                    <div class="about-highlight-card__icon"><img src="/aventour/assets/images/icons/icon-29.png" alt=""></div>
                    <h3 data-cms-field="feature_two_title">{{ $featureTwoTitle }}</h3>
                    <x-rich-text data-cms-field="feature_two_body" :content="$featureTwoBody" />
                </article>
            </div>
        </div>
    </section>

    {{-- Founder --}}
    <section class="about-founder-section sec-pad bg-color-1">
        <div class="auto-container">
            <div class="about-founder-grid">
                <figure class="about-founder-grid__photo">
                    <img src="{{ $media('founder_image', '/images/team/jerry-ringo.jpg') }}" alt="{{ $text('founder_name') }}" style="object-position: {{ $text('founder_image_position') }};">
                </figure>
                <div class="about-founder-grid__copy">
                    <div class="sec-title">
                        <div class="sub-title"><i class="flaticon-parachuting"></i><span data-cms-field="founder_subtitle">{{ $text('founder_subtitle') }}</span></div>
                        <h2 data-cms-field="founder_name">{{ $text('founder_name') }}</h2>
                        <p class="about-founder-role" data-cms-field="founder_role">{{ $text('founder_role') }}</p>
                    </div>
                    <div class="about-founder-grid__text">
                        <x-rich-text data-cms-field="founder_bio" :content="$pageContent['founder_bio'] ?? null" :fallback="$text('founder_bio')" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission and vision --}}
    <section class="about-mission-section pb_90" data-cms-section="about-mission">
        <div class="auto-container">
            <div class="sec-title centred mb_50">
                <div class="sub-title"><i class="flaticon-parachuting"></i><span data-cms-field="mission_subtitle">{{ $pageContent['mission_subtitle'] ?? 'Mission & Vision' }}</span></div>
                <h2 data-cms-field="mission_heading">{{ $pageContent['mission_heading'] ?? 'What Guides Our Work in Tanzania' }}</h2>
                <x-rich-text class="mt_12" data-cms-field="mission_intro" :content="$pageContent['mission_intro'] ?? null" fallback="We exist to make Tanzania travel practical, well paced, and locally grounded from first enquiry to final drop-off." />
            </div>
            <div class="row clearfix">
                <div class="col-lg-6 col-md-12 col-sm-12 mb_30">
                    <article class="about-info-card">
                        <span class="about-info-card__label" data-cms-field="mission_label">{{ $text('mission_label') }}</span>
                        <h3 data-cms-field="mission_title">{{ $pageContent['mission_title'] ?? 'Plan Tanzania trips that work on the ground' }}</h3>
                        <x-rich-text data-cms-field="mission_body" :content="$pageContent['mission_body'] ?? null" :fallback="$text('mission_body')" />
                        <x-rich-text data-cms-field="mission_note" :content="$pageContent['mission_note'] ?? null" :fallback="$text('mission_note')" />
                        <ul class="about-info-card__list">
                            @foreach ($copy->lines($pageContent, 'mission_points') as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 mb_30">
                    <article class="about-info-card about-info-card--alt">
                        <span class="about-info-card__label" data-cms-field="vision_label">{{ $text('vision_label') }}</span>
                        <h3 data-cms-field="vision_title">{{ $pageContent['vision_title'] ?? 'Be a trusted Arusha partner for Africa travel' }}</h3>
                        <x-rich-text data-cms-field="vision_body" :content="$pageContent['vision_body'] ?? null" fallback="We aim to be the company travelers return to for Tanzania wildlife, Kilimanjaro, and short regional add-ons because the planning felt straightforward and the field delivery matched the promise." />
                        <ul class="about-info-card__list">
                            @foreach ($copy->lines($pageContent, 'vision_points') as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- Our story / approach --}}
    <section class="about-story-section sec-pad bg-color-1" data-cms-section="about-story">
        <div class="auto-container">
            <div class="about-story-grid">
                <div class="about-story-grid__copy">
                    <div class="sec-title">
                        <div class="sub-title"><i class="flaticon-parachuting"></i><span data-cms-field="story_subtitle">{{ $pageContent['story_subtitle'] ?? 'Our Story' }}</span></div>
                        <h2 data-cms-field="story_heading">{{ $pageContent['story_heading'] ?? 'Built Around Northern Tanzania Travel' }}</h2>
                    </div>
                    <div class="about-story-grid__text">
                        <x-rich-text data-cms-field="story_body_1" :content="$pageContent['story_body_1'] ?? null" fallback="Tanzania Safaris and Trekking grew from day-to-day work on the Northern Circuit: Tarangire game drives, Serengeti plains routes, Ngorongoro crater mornings, and Kilimanjaro departures from Moshi and Arusha. That field experience shapes how we write packages and advise clients." />
                        <x-rich-text data-cms-field="story_body_2" :content="$pageContent['story_body_2'] ?? null" fallback="Instead of selling one generic tour style, we help you choose the right format. Lodge or camping safari. Five-day Marangu or eight-day Lemosho. A one-day crater visit or a longer circuit that includes Lake Eyasi. The goal is a trip that fits your dates, fitness, and travel style." />
                        <x-rich-text data-cms-field="story_body_3" :content="$pageContent['story_body_3'] ?? null" fallback="Every enquiry is handled by people who understand park fees, gate timing, altitude pacing, and seasonal wildlife patterns. That local detail is what turns a brochure idea into a workable Tanzania itinerary." />
                    </div>
                    <div class="about-story-grid__meta">
                        @foreach ([1, 2, 3] as $fact)
                            <article class="about-story-fact">
                                <span class="about-story-fact__index">{{ str_pad((string) $fact, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="about-story-fact__copy">
                                    <strong>{{ $text('story_fact_'.$fact.'_label') }}</strong>
                                    <span>{{ $text('story_fact_'.$fact.'_value') }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                <aside class="about-story-grid__media">
                    <div class="about-story-grid__sticky">
                        <figure>
                            <img src="{{ $media('story_image', $img(4)) }}" alt="{{ $text('story_image_alt') }}" style="object-position: {{ $text('story_image_position') }};">
                        </figure>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="about-team-section sec-pad">
        <div class="auto-container">
            <div class="sec-title centred mb_50">
                <div class="sub-title"><i class="flaticon-parachuting"></i><span data-cms-field="team_subtitle">{{ $text('team_subtitle') }}</span></div>
                <h2 data-cms-field="team_heading">{{ $text('team_heading') }}</h2>
                <div class="mt_12"><x-rich-text data-cms-field="team_intro" :content="$pageContent['team_intro'] ?? null" :fallback="$text('team_intro')" /></div>
            </div>
            <div class="about-team-grid">
                @foreach ($teamMembers as $member)
                    <article class="about-team-card">
                        <figure class="about-team-card__photo">
                            <img src="{{ $member['photo'] }}" alt="{{ $member['name'] }}" style="object-position: {{ $member['position'] }};">
                        </figure>
                        <div class="about-team-card__body">
                            <h3>{{ $member['name'] }}</h3>
                            <p class="about-team-card__role">{{ $member['role'] }}</p>
                            <div class="about-team-card__bio" hidden>
                                @foreach ($copy->paragraphs($member['bio']) as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <button type="button" class="theme-btn about-team-card__more" data-team-read aria-haspopup="dialog">
                                <span>{{ $text('team_button') }}</span><i class="flaticon-arrow"></i>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <dialog class="about-team-dialog" id="about-team-dialog" aria-labelledby="about-team-dialog-title">
        <button type="button" class="about-team-dialog__close" data-team-close aria-label="Close">
            <i class="flaticon-failed"></i>
        </button>
        <figure class="about-team-dialog__photo">
            <img src="" alt="">
        </figure>
        <h3 id="about-team-dialog-title"></h3>
        <p class="about-team-dialog__role"></p>
        <div class="about-team-dialog__bio"></div>
    </dialog>

    {{-- What we offer --}}
    <section class="about-services-section sec-pad">
        <div class="auto-container">
            <div class="sec-title centred mb_50">
                <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('offers_subtitle') }}</span></div>
                <h2>{{ $text('offers_heading') }}</h2>
                <div class="mt_12"><x-rich-text :content="$pageContent['offers_intro'] ?? null" :fallback="$text('offers_intro')" /></div>
            </div>
            <div class="about-offers-grid">
                @foreach ($offerFallbacks as $index => $galleryIndex)
                    <article class="about-service-card">
                        <figure class="about-service-card__image">
                            <img src="{{ $media('offer_'.$index.'_image', $img($galleryIndex)) }}" alt="{{ $text('offer_'.$index.'_title') }}">
                        </figure>
                        <h3>{{ $text('offer_'.$index.'_title') }}</h3>
                        <x-rich-text :content="$pageContent['offer_'.$index.'_body'] ?? null" :fallback="$text('offer_'.$index.'_body')" />
                        <a href="{{ $text('offer_'.$index.'_url') }}">{{ $text('offer_'.$index.'_link_label') }} <i class="flaticon-arrow"></i></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="about-why-section sec-pad bg-color-1">
        <div class="auto-container">
            <div class="sec-title centred mb_50">
                <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('why_subtitle') }}</span></div>
                <h2>{{ $text('why_heading') }}</h2>
                <div class="mt_12"><x-rich-text :content="$pageContent['why_intro'] ?? null" :fallback="$text('why_intro')" /></div>
            </div>
            <div class="row clearfix">
                @foreach ([1 => 9, 2 => 10, 3 => 11, 4 => 12] as $index => $icon)
                    <div class="col-lg-3 col-md-6 col-sm-12 mb_30">
                        <article class="about-why-card">
                            <div class="icon-box"><img src="/aventour/assets/images/icons/icon-{{ $icon }}.png" alt=""></div>
                            <h3>{{ $text('why_'.$index.'_title') }}</h3>
                            <x-rich-text :content="$pageContent['why_'.$index.'_body'] ?? null" :fallback="$text('why_'.$index.'_body')" />
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="about-values-section sec-pad">
        <div class="auto-container">
            <div class="row clearfix align-items-center">
                <div class="col-lg-5 col-md-12 col-sm-12 mb_30">
                    <div class="sec-title">
                        <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('values_subtitle') }}</span></div>
                        <h2>{{ $text('values_heading') }}</h2>
                        <div class="mt_15"><x-rich-text :content="$pageContent['values_intro'] ?? null" :fallback="$text('values_intro')" /></div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 col-sm-12">
                    <div class="about-values-list">
                        @foreach ([1, 2, 3, 4] as $index)
                            <article>
                                <h3>{{ $text('value_'.$index.'_title') }}</h3>
                                <x-rich-text :content="$pageContent['value_'.$index.'_body'] ?? null" :fallback="$text('value_'.$index.'_body')" />
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="about-stats-section pb_90">
        <div class="auto-container">
            <div class="funfact-box centred">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                        <div class="funfact-block-one">
                            <div class="light-icon"><i class="flaticon-traveler"></i></div>
                            <div class="count-outer">
                                <span class="odometer" data-count="{{ max($packageCount, 10) }}">00</span><span class="symble">{{ $text('stat_1_suffix') }}</span>
                            </div>
                            <h3>{{ $text('stat_1_label') }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                        <div class="funfact-block-one">
                            <div class="light-icon"><i class="flaticon-language"></i></div>
                            <div class="count-outer">
                                <span class="odometer" data-count="{{ max($destinationCount, 5) }}">00</span><span class="symble">{{ $text('stat_2_suffix') }}</span>
                            </div>
                            <h3>{{ $text('stat_2_label') }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                        <div class="funfact-block-one">
                            <div class="light-icon"><i class="flaticon-traveler"></i></div>
                            <div class="count-outer">
                                <span class="odometer" data-count="{{ (int) $text('stat_3_count') }}">00</span>@if ($text('stat_3_suffix') !== '')<span class="symble">{{ $text('stat_3_suffix') }}</span>@endif
                            </div>
                            <h3>{{ $text('stat_3_label') }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                        <div class="funfact-block-one">
                            <div class="light-icon"><i class="flaticon-traveler"></i></div>
                            <div class="count-outer">
                                <span class="odometer" data-count="{{ (int) $text('stat_4_count') }}">00</span>@if ($text('stat_4_suffix') !== '')<span class="symble">{{ $text('stat_4_suffix') }}</span>@endif
                            </div>
                            <h3>{{ $text('stat_4_label') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- How we work --}}
    <section class="about-process-section sec-pad bg-color-1">
        <div class="auto-container">
            <div class="sec-title centred mb_50">
                <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('process_subtitle') }}</span></div>
                <h2>{{ $text('process_heading') }}</h2>
                <div class="mt_12"><x-rich-text :content="$pageContent['process_intro'] ?? null" :fallback="$text('process_intro')" /></div>
            </div>
            <div class="row clearfix">
                @foreach ([1, 2, 3, 4] as $index)
                    <div class="col-lg-3 col-md-6 col-sm-12 mb_30">
                        <article class="about-process-card">
                            <span class="about-process-card__step">{{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $text('process_'.$index.'_title') }}</h3>
                            <x-rich-text :content="$pageContent['process_'.$index.'_body'] ?? null" :fallback="$text('process_'.$index.'_body')" />
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Promise --}}
    <section class="about-promise-section pb_90">
        <div class="auto-container">
            <div class="about-promise-banner">
                <div class="sec-title centred">
                    <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('promise_subtitle') }}</span></div>
                    <h2>{{ $text('promise_heading') }}</h2>
                </div>
                <x-rich-text :content="$pageContent['promise_body'] ?? null" :fallback="$text('promise_body')" />
                <p class="about-promise-banner__close">{{ $text('promise_close') }}</p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="about-cta-section sec-pad">
        <div class="auto-container">
            <div class="about-cta-banner" style="background-image: url('{{ $media('cta_image', $img(2)) }}');">
                <div class="about-cta-banner__overlay"></div>
                <div class="about-cta-banner__content">
                    <div class="sec-title light">
                        <div class="sub-title"><i class="flaticon-parachuting"></i><span>{{ $text('cta_subtitle') }}</span></div>
                        <h2>{{ $text('cta_heading') }}</h2>
                        <div class="mt_12"><x-rich-text :content="$pageContent['cta_body'] ?? null" :fallback="$text('cta_body')" /></div>
                    </div>
                    <div class="about-cta-banner__actions">
                        <a href="{{ route('packages.index') }}" class="theme-btn"><span>{{ $text('cta_primary_label') }}</span><i class="flaticon-arrow"></i></a>
                        <a href="{{ route('contact') }}" class="theme-btn about-cta-banner__secondary"><span>{{ $text('cta_secondary_label') }}</span><i class="flaticon-arrow"></i></a>
                        <a href="{{ route('book-now') }}" class="theme-btn about-cta-banner__secondary"><span>{{ $text('cta_book_label') }}</span><i class="flaticon-arrow"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const dialog = document.getElementById('about-team-dialog');
            if (!dialog) {
                return;
            }

            const photo = dialog.querySelector('.about-team-dialog__photo img');
            const title = dialog.querySelector('#about-team-dialog-title');
            const role = dialog.querySelector('.about-team-dialog__role');
            const bio = dialog.querySelector('.about-team-dialog__bio');
            let lastTrigger = null;

            const openFrom = (button) => {
                const card = button.closest('.about-team-card');
                const source = card?.querySelector('.about-team-card__photo img');
                const sourceBio = card?.querySelector('.about-team-card__bio');
                if (!card || !source || !sourceBio) {
                    return;
                }

                photo.src = source.currentSrc || source.src;
                photo.alt = source.alt;
                photo.className = source.className;
                photo.style.objectPosition = source.style.objectPosition || '50% 35%';
                title.textContent = card.querySelector('h3')?.textContent?.trim() ?? '';
                role.textContent = card.querySelector('.about-team-card__role')?.textContent?.trim() ?? '';
                bio.innerHTML = sourceBio.innerHTML;
                lastTrigger = button;

                const scrollY = window.scrollY;
                if (dialog.parentElement !== document.body) {
                    document.body.appendChild(dialog);
                }
                dialog.showModal();
                window.scrollTo(0, scrollY);
                requestAnimationFrame(() => window.scrollTo(0, scrollY));
            };

            document.querySelectorAll('[data-team-read]').forEach((button) => {
                button.addEventListener('click', () => openFrom(button));
            });

            dialog.querySelector('[data-team-close]')?.addEventListener('click', () => dialog.close());

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });

            dialog.addEventListener('close', () => {
                const scrollY = window.scrollY;
                lastTrigger?.focus({ preventScroll: true });
                window.scrollTo(0, scrollY);
            });
        })();
    </script>
@endpush
