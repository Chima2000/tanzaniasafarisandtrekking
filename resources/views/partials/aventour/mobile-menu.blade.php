@php
    $menuPhone = $siteSettings['phone'] ?? '+255 769 079 298';
    $menuEmail = $siteSettings['email'] ?? 'info@tanzaniasafarisandtrekking.com';
    $menuAddress = $siteSettings['address'] ?? 'Arusha, Tanzania';
    $menuPhoneHref = 'tel:'.preg_replace('/\s+/', '', $menuPhone);
    $menuSocials = [
        ['key' => 'twitter_url', 'icon' => 'fab fa-twitter', 'label' => 'X / Twitter'],
        ['key' => 'facebook_url', 'icon' => 'fab fa-facebook-square', 'label' => 'Facebook'],
        ['key' => 'instagram_url', 'icon' => 'fab fa-instagram', 'label' => 'Instagram'],
        ['key' => 'youtube_url', 'icon' => 'fab fa-youtube', 'label' => 'YouTube'],
    ];
@endphp
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo">@include('partials.aventour.brand-logo', ['logoVariant' => 'white'])</div>
        <div class="menu-outer"></div>
        <div class="contact-info">
            <h4>Contact Info</h4>
            <ul>
                <li>{{ $menuAddress }}</li>
                <li><a href="{{ $menuPhoneHref }}">{{ $menuPhone }}</a></li>
                <li><a href="mailto:{{ $menuEmail }}">{{ $menuEmail }}</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                @foreach ($menuSocials as $social)
                    @php
                        $socialUrl = $siteSettings[$social['key']] ?? '';
                    @endphp
                    <li>
                        <a href="{{ $socialUrl !== '' ? $socialUrl : route('home') }}" aria-label="{{ $social['label'] }}" @if ($socialUrl !== '') target="_blank" rel="noopener" @endif>
                            <span class="{{ $social['icon'] }}"></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</div>
