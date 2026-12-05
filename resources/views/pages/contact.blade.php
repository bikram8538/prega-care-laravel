@extends('layouts.app')
@section('title', 'Contact | '.config('motherhood.brand'))
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">LET'S CONNECT</span><h1>Questions are <em>welcome here.</em></h1><p>Want to understand the course or ask about the learning format? Send a note and the team can get back to you.</p></div></section>
<section class="section contact-section"><div class="container contact-grid"><div class="contact-info"><span class="eyebrow">GET IN TOUCH</span><h2>We're happy to <em>help.</em></h2><p>Share what you'd like to know and we'll point you in the right direction.</p><div class="contact-detail"><span>✉</span><div><small>EMAIL</small><a href="mailto:{{ config('motherhood.contact_email') }}">{{ config('motherhood.contact_email') }}</a></div></div><div class="contact-detail"><span>☏</span><div><small>PHONE / WHATSAPP</small><a href="https://wa.me/{{ config('motherhood.whatsapp') }}" target="_blank" rel="noopener">{{ config('motherhood.phone') }}</a></div></div><div class="contact-detail"><span>⌖</span><div><small>CLINIC ADDRESS</small><p>{{ config('motherhood.location') }}</p></div></div></div>
<div class="contact-form-wrap">
    @if(session('status'))<div class="alert success" role="status">{{ session('status') }}</div>@endif
    @if(session('error'))<div class="alert error" role="alert">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert error" role="alert">Please check the form fields and try again.</div>@endif
    <form method="POST" action="{{ route('contact.store') }}" class="contact-form">
        @csrf
        <label for="name">Your name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
        <label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email">
        @error('email')<small class="field-error">{{ $message }}</small>@enderror
        <label for="phone">Phone number <span>(optional)</span></label><input id="phone" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel">
        <label for="message">How can we help?</label><textarea id="message" name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea>
        @error('message')<small class="field-error">{{ $message }}</small>@enderror
        <button class="btn" type="submit">Send your message <span aria-hidden="true">↗</span></button>
        <small class="form-note">Please don't use this form for urgent medical concerns. Contact your healthcare provider or local emergency service.</small>
    </form>
</div></div></section>
@endsection
