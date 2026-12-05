@extends('layouts.app')

@section('title', 'Prega Care by Dr. Khushboo | Your Pregnancy Video Guide')

@section('meta_description', 'Explore doctor-guided pregnancy learning with Prega Care by Dr. Khushboo. Weekly pregnancy guidance, baby development, nutrition, yoga, birth preparation and newborn care.')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                PREGA CARE BY DR. KHUSHBOO
            </span>

            <h1>
                Your pregnancy.<br>
                Your journey.<br>
                <em>Expert guidance.</em>
            </h1>

            <p class="hero-lead">
                Pregnancy brings a thousand questions. Find clear, doctor-guided
                video lessons to help you understand every stage, prepare with
                confidence and make informed conversations with your doctor.
            </p>

            <div class="hero-actions">
                <a class="btn" href="{{ route('course') }}">
                    Explore the course <span aria-hidden="true">↗</span>
                </a>
                <a class="text-link" href="#learning">
                    Discover what you'll learn <span aria-hidden="true">↓</span>
                </a>
            </div>

            <div class="hero-note">
                <span class="note-icon">✿</span>
                <span>
                    <strong>Guidance for every stage of pregnancy</strong><br>
                    <small>Learn at your own pace, whenever you need it.</small>
                </span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-photo-wrap">
                <img
                    src="https://images.unsplash.com/photo-1531983412531-1f49a365ffed?auto=format&fit=crop&w=1100&q=85"
                    alt="Expectant mother enjoying a peaceful moment during pregnancy"
                >
            </div>

            <div class="floating-card">
                <span class="floating-flower">✿</span>
                <span>
                    <strong>40 weeks of guidance</strong>
                    <small>One informed step at a time.</small>
                </span>
            </div>

            <span class="hero-sun" aria-hidden="true"></span>
        </div>
    </div>

    <div class="hero-bottom container">
        <span>Pregnancy</span><i></i>
        <span>Baby development</span><i></i>
        <span>Birth preparation</span><i></i>
        <span>Newborn care</span>
    </div>
</section>

{{-- TRUST STRIP --}}
<section class="trust-strip">
    <div class="container trust-inner">
        <span>YOUR PREGNANCY LEARNING COMPANION</span>
        <span>✦ Weekly pregnancy guidance</span>
        <span>✦ Expert-led learning</span>
        <span>✦ Learn at your own pace</span>
    </div>
</section>

{{-- INTRODUCTION --}}
<section class="section intro-section">
    <div class="container split-intro">
        <div>
            <span class="eyebrow">WELCOME TO PREGA CARE</span>
            <h2>
                Knowledge makes the journey clearer.
                <em>Confidence makes it yours.</em>
            </h2>
        </div>

        <div>
            <p class="body-large">
                Prega Care by Dr. Khushboo brings pregnancy education and
                practical guidance together in one learning journey. From
                understanding your baby's development to preparing for
                childbirth, explore topics that help you feel more informed
                at every stage.
            </p>
            <a class="text-link" href="{{ route('about') }}">
                Know more about Prega Care <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

{{-- LEARNING PATH --}}
<section class="section course-section" id="learning">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">YOUR 9-MONTH LEARNING JOURNEY</span>
                <h2>Guidance for every <em>chapter.</em></h2>
            </div>
            <a class="text-link" href="{{ route('course') }}">
                Explore the course <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="course-grid">
            <article class="course-card">
                <div class="course-image">
                    <img
                        src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=850&q=85"
                        alt="Expectant mother relaxing at home"
                    >
                    <span>01</span>
                </div>
                <div class="course-card-body">
                    <small>FIRST & SECOND TRIMESTER</small>
                    <h3>Understand your pregnancy</h3>
                    <p>
                        Explore weekly changes, your baby's development,
                        common symptoms, medical tests and nutrition basics.
                    </p>
                    <a href="{{ route('course') }}">
                        Discover the lessons <b>↗</b>
                    </a>
                </div>
            </article>

            <article class="course-card">
                <div class="course-image">
                    <img
                        src="https://images.unsplash.com/photo-1519689680058-324335c77eba?auto=format&fit=crop&w=850&q=85"
                        alt="A calm and welcoming space prepared for a baby"
                    >
                    <span>02</span>
                </div>
                <div class="course-card-body">
                    <small>THIRD TRIMESTER</small>
                    <h3>Prepare for childbirth</h3>
                    <p>
                        Learn about labour, delivery preparation, warning
                        signs and important conversations with your doctor.
                    </p>
                    <a href="{{ route('course') }}">
                        Discover the lessons <b>↗</b>
                    </a>
                </div>
            </article>

            <article class="course-card">
                <div class="course-image">
                    <img
                        src="https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=850&q=85"
                        alt="A mother sharing a tender moment with her baby"
                    >
                    <span>03</span>
                </div>
                <div class="course-card-body">
                    <small>AFTER DELIVERY</small>
                    <h3>Care for mother and baby</h3>
                    <p>
                        Explore postpartum recovery, breastfeeding,
                        newborn hygiene and everyday baby-care topics.
                    </p>
                    <a href="{{ route('course') }}">
                        Discover the lessons <b>↗</b>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- FEATURE SECTION --}}
<section class="feature-band">
    <div class="container feature-grid">
        <div class="feature-photo">
            <img
                src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1000&q=85"
                alt="A woman practising a gentle yoga pose"
            >
        </div>

        <div class="feature-copy">
            <span class="eyebrow">MORE THAN PREGNANCY INFORMATION</span>
            <h2>
                Care for your body.
                <em>Care for your wellbeing.</em>
            </h2>
            <p>
                Explore learning topics covering pregnancy nutrition,
                prenatal yoga, pranayama, relaxation and emotional wellbeing.
                Always discuss exercise, diet and individual health needs
                with your healthcare professional.
            </p>
            <a class="btn btn-outline" href="{{ route('course') }}">
                Explore learning topics <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</section>

{{-- WHAT YOU WILL LEARN --}}
<section class="section why-section">
    <div class="container">
        <div class="center-heading">
            <span class="eyebrow">WHAT YOU'LL LEARN</span>
            <h2>Everything begins with <em>understanding.</em></h2>
            <p>
                Explore important pregnancy and early-parenthood topics
                through a structured learning experience.
            </p>
        </div>

        <div class="benefit-grid">
            <div class="benefit">
                <span>♡</span>
                <h3>Baby development</h3>
                <p>Understand how your baby grows and develops during pregnancy.</p>
            </div>

            <div class="benefit">
                <span>✧</span>
                <h3>Tests & reports</h3>
                <p>Learn about common pregnancy tests, scans and reports.</p>
            </div>

            <div class="benefit">
                <span>❀</span>
                <h3>Nutrition & wellbeing</h3>
                <p>Explore pregnancy nutrition and wellbeing-related topics.</p>
            </div>

            <div class="benefit">
                <span>◷</span>
                <h3>Warning signs</h3>
                <p>Learn about symptoms that may require prompt medical attention.</p>
            </div>
        </div>

        <div style="text-align:center;margin-top:35px;">
            <a class="text-link" href="{{ route('course') }}">
                View all course topics <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

{{-- DOCTOR INTRODUCTION --}}
<section class="section about-story">
    <div class="container about-grid">
        <div class="about-image">
            <img
                src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1000&q=85"
                alt="Illustrative portrait of a woman healthcare professional"
            >
        </div>

        <div>
            <span class="eyebrow">MEET THE FOUNDER</span>
            <h2>
                Pregnancy guidance with
                <em>Dr. Khushboo Saxena.</em>
            </h2>

            <p>
                Prega Care is founded by Dr. Khushboo Saxena, an
                obstetrician and gynaecologist. The learning experience
                brings together pregnancy education and contributions
                across important areas of maternal and newborn wellbeing.
            </p>

            <p>
                The goal is simple: help expecting parents understand
                important topics and feel better prepared for discussions
                and decisions with their own healthcare team.
            </p>

            <a class="btn btn-outline" href="{{ route('about') }}">
                Meet Prega Care <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</section>

{{-- BRAND PROMISE --}}
<section class="testimonial-section">
    <div class="container testimonial-inner">
        <span class="quote-mark">“</span>
        <p class="quote">
            An informed pregnancy journey begins with the right
            knowledge, thoughtful guidance and the confidence to ask questions.
        </p>
        <small>THE PREGA CARE APPROACH</small>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="cta-section">
    <div class="container cta-inner">
        <div>
            <span class="eyebrow">LET'S BEGIN YOUR LEARNING JOURNEY</span>
            <h2>
                Every question deserves
                <em>clear guidance.</em>
            </h2>
            <p>
                Explore the Prega Care course or get in touch with our team
                to learn more.
            </p>
        </div>

        <a class="btn btn-dark" href="{{ route('contact') }}">
            Get in touch <span aria-hidden="true">↗</span>
        </a>
    </div>
</section>

@endsection
