@extends('layouts.app')
@section('title', config('motherhood.brand').' | Pregnancy, Birth & Baby Care')
@section('meta_description', 'Gentle, expert-informed learning for pregnancy, childbirth preparation, postpartum recovery, breastfeeding and newborn care.')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> DOCTOR-GUIDED PREGNANCY SUPPORT</span>
            <h1>Feel informed.<br><em>Feel supported.</em><br>Feel ready.</h1>
            <p class="hero-lead">A thoughtful learning journey for pregnancy, childbirth, postpartum recovery and caring for your newborn — at your own pace.</p>
            <div class="hero-actions"><a class="btn" href="{{ route('course') }}">Explore the course <span aria-hidden="true">↗</span></a><a class="text-link" href="#journey">See what you'll learn <span aria-hidden="true">↓</span></a></div>
            <div class="hero-note"><span class="note-icon">✳</span><span><strong>Small lessons. Meaningful confidence.</strong><br><small>Learn in your own time, revisit whenever you need.</small></span></div>
        </div>
        <div class="hero-visual">
            <div class="hero-photo-wrap">
                <img src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=1100&q=85" alt="A parent gently holding a young child in a warm, natural home setting">
            </div>
            <div class="floating-card"><span class="floating-flower">✿</span><span><strong>One step at a time</strong><small>You're learning as you grow.</small></span></div>
            <span class="hero-sun" aria-hidden="true"></span>
        </div>
    </div>
    <div class="hero-bottom container"><span>Pregnancy</span><i></i><span>Birth preparation</span><i></i><span>Postpartum</span><i></i><span>Newborn care</span></div>
</section>

<section class="trust-strip"><div class="container trust-inner"><span>DESIGNED FOR REAL-LIFE PARENTING</span><span>✦ Bite-sized recorded lessons</span><span>✦ Practical everyday guidance</span><span>✦ Learn at your own pace</span></div></section>

<section class="section intro-section" id="journey">
    <div class="container split-intro">
        <div><span class="eyebrow">A LITTLE SUPPORT GOES A LONG WAY</span><h2>Motherhood is a journey.<br><em>You don't have to figure it all out alone.</em></h2></div>
        <div><p class="body-large">From the first trimester to the first days with your baby, find clear, approachable lessons that help you understand what may lie ahead and prepare questions for your care team.</p><a class="text-link" href="{{ route('about') }}">Discover our approach <span aria-hidden="true">→</span></a></div>
    </div>
</section>

<section class="section course-section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">YOUR LEARNING PATH</span><h2>Care for every <em>chapter.</em></h2></div><a class="text-link" href="{{ route('course') }}">View full curriculum <span aria-hidden="true">→</span></a></div>
        <div class="course-grid">
            <article class="course-card"><div class="course-image"><img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=850&q=85" alt="Expectant parent relaxing at home in soft natural light"><span>01</span></div><div class="course-card-body"><small>THE PREGNANCY CHAPTER</small><h3>Pregnancy, trimester by trimester</h3><p>Understand common changes, nutrition basics, wellbeing and the questions worth discussing with your doctor.</p><a href="{{ route('course') }}#pregnancy">Explore module <b>↗</b></a></div></article>
            <article class="course-card"><div class="course-image"><img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?auto=format&fit=crop&w=850&q=85" alt="Peaceful, sunlit neutral room prepared for a new baby"><span>02</span></div><div class="course-card-body"><small>THE BIRTH CHAPTER</small><h3>Prepare for childbirth</h3><p>Explore hospital planning, the labour process, delivery preparation and ways to communicate with your care team.</p><a href="{{ route('course') }}#birth">Explore module <b>↗</b></a></div></article>
            <article class="course-card"><div class="course-image"><img src="https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=850&q=85" alt="Close, tender moment between a mother and her baby"><span>03</span></div><div class="course-card-body"><small>THE FOURTH TRIMESTER</small><h3>Postpartum & newborn care</h3><p>Learn about recovery, feeding, newborn hygiene, everyday care and when to seek professional help.</p><a href="{{ route('course') }}#postpartum">Explore module <b>↗</b></a></div></article>
        </div>
    </div>
</section>

<section class="feature-band">
    <div class="container feature-grid">
        <div class="feature-photo"><img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1000&q=85" alt="A woman practising a gentle yoga stretch in a calm, bright studio"></div>
        <div class="feature-copy"><span class="eyebrow">WELLBEING, YOUR WAY</span><h2>Make room for <em>yourself, too.</em></h2><p>Explore gentle, pregnancy-appropriate movement concepts, relaxation and meditation. Any activity during pregnancy should be cleared with your own healthcare professional.</p><a class="btn btn-outline" href="{{ route('course') }}#wellbeing">Explore wellbeing lessons <span aria-hidden="true">↗</span></a></div>
    </div>
</section>

<section class="section why-section">
    <div class="container">
        <div class="center-heading"><span class="eyebrow">A GENTLER WAY TO LEARN</span><h2>Made to fit into <em>your life.</em></h2><p>Reassuring, practical learning you can return to whenever you need a refresher.</p></div>
        <div class="benefit-grid">
            <div class="benefit"><span>◷</span><h3>Learn at your pace</h3><p>Pre-recorded lessons let you pause, revisit and learn around your day.</p></div>
            <div class="benefit"><span>♡</span><h3>Practical topics</h3><p>Explore the everyday questions that come up through pregnancy and early parenthood.</p></div>
            <div class="benefit"><span>✧</span><h3>Expert-led sessions</h3><p>Make space for contributions from qualified health and wellbeing professionals.</p></div>
            <div class="benefit"><span>❀</span><h3>Clear, simple language</h3><p>Approachable explanations that help you prepare for conversations with your care team.</p></div>
        </div>
    </div>
</section>

<section class="testimonial-section">
    <div class="container testimonial-inner"><span class="quote-mark">“</span><p class="quote">A little knowledge can make a big difference to how supported and prepared you feel.</p><small>THE PREGA CARE PROMISE</small><p class="testimonial-note">This is a brand statement, not a customer testimonial.</p></div>
</section>

<section class="cta-section"><div class="container cta-inner"><div><span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span><h2>Take the next step with <em>confidence.</em></h2><p>Explore the learning path and find the topics that matter to you right now.</p></div><a class="btn btn-dark" href="{{ route('contact') }}">Ask us about the course <span aria-hidden="true">↗</span></a></div></section>
@endsection
