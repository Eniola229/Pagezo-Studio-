@extends('layouts.marketing')
@section('title', setting('seo.contact.title') ?: __('Contact us'))
@section('description', setting('seo.contact.description') ?: __('Questions, feedback or a problem? Send us a message.'))
@section('content')
<section class="section"><div class="container"><div class="split" style="align-items:start">
  <div><h1 class="h1">{{ __('Contact us') }}</h1><p class="lead mt16">{{ __('Tell us what you need and we will get back to you by email.') }}</p>
    <ul class="checklist mt24"><li><x-icon name="clock" :size="18" /><span>{{ __('We usually reply within one business day.') }}</span></li><li><x-icon name="book-open" :size="18" /><span>{{ __('Many answers are in the') }} <a href="{{ route('help.index', [], false) }}">{{ __('help centre') }}</a>.</span></li></ul></div>
  <form class="card" method="POST" action="{{ route('contact.send', [], false) }}" novalidate>
    @csrf
    <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <x-field name="name" :label="__('Your name')" required autocomplete="name" />
    <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" />
    <x-field name="subject" :label="__('Subject')" required />
    <x-field name="message" type="textarea" :label="__('Message')" required rows="6" />
    <button class="btn btn--primary btn--lg" type="submit" data-loading>{{ __('Send message') }}</button>
  </form>
</div></div></section>
@endsection
