<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8e6de">
    <meta name="description" content="@yield('meta_description', config('motherhood.tagline').' Pregnancy, childbirth, postpartum and newborn-care learning.')">
    <title>@yield('title', config('motherhood.brand').' | Pregnancy & Newborn Care')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('head')
</head>
<body>
    <div class="announcement">A calmer, more informed journey into motherhood <span aria-hidden="true">✦</span> Learn at your own pace</div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ config('motherhood.brand') }} home">
                <span class="brand-mark" aria-hidden="true">✿</span>
                <span>{{ config('motherhood.brand') }}<small>PREGNANCY • MOTHER • BABY</small></span>
            </a>
            <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-nav">☰</button>
            <nav id="main-nav" class="main-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('course') }}" class="{{ request()->routeIs('course') ? 'active' : '' }}">The course</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Our approach</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                <a class="btn btn-small" href="{{ route('contact') }}">Start your journey <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="brand brand-light" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">✿</span><span>{{ config('motherhood.brand') }}<small>PREGNANCY • MOTHER • BABY</small></span></a>
                <p class="footer-intro">Thoughtful learning for pregnancy, birth, recovery and the early days with your baby.</p>
            </div>
            <div><h3>Explore</h3><a href="{{ route('course') }}">Course curriculum</a><a href="{{ route('about') }}">Our approach</a><a href="{{ route('contact') }}">Get in touch</a></div>
            <div><h3>Say hello</h3><p>{{ config('motherhood.location') }}</p><a href="mailto:{{ config('motherhood.contact_email') }}">{{ config('motherhood.contact_email') }}</a><a href="tel:{{ preg_replace('/[^0-9+]/', '', config('motherhood.phone')) }}">{{ config('motherhood.phone') }}</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} {{ config('motherhood.brand') }}. All rights reserved.</span><a href="{{ route('privacy') }}">Privacy & disclaimer</a><span>Made with care <span aria-hidden="true">♡</span></span></div>
    </footer>
    <a class="whatsapp-float" href="https://wa.me/{{ config('motherhood.whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">✆</a>
    <script src="{{ asset('js/site.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
