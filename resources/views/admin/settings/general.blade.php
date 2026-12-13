@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="page-head"><div><h1>General settings</h1></div></div>
<form method="POST" action="{{ route('admin.settings.general.update', [], false) }}" class="stack g24 narrow">@csrf @method('PUT')
  <div class="card"><h2 class="h3 mb16">Contact</h2>
    <x-field name="site_contact_email" type="email" label="Contact form recipient" :value="$values['site.contact_email']" hint="Messages from the contact page are emailed here." />
    <x-field name="site_support_email" type="email" label="Support email" :value="$values['site.support_email']" />
    <x-field name="site_announcement" label="Announcement banner" :value="$values['site.announcement']" hint="Short message shown to visitors. Leave empty for none." /></div>
  <div class="card"><h2 class="h3 mb16">Social links</h2>
    <x-field name="social_x" label="X" :value="$values['social.x']" placeholder="https://x.com/..." />
    <x-field name="social_instagram" label="Instagram" :value="$values['social.instagram']" placeholder="https://instagram.com/..." />
    <x-field name="social_youtube" label="YouTube" :value="$values['social.youtube']" placeholder="https://youtube.com/..." />
    <x-field name="social_linkedin" label="LinkedIn" :value="$values['social.linkedin']" placeholder="https://linkedin.com/..." /></div>
  <div class="card"><h2 class="h3 mb8">Company details</h2><p class="small muted mb16">Filled into the legal documents.</p>
    <x-field name="company_legal_name" label="Legal name" :value="$values['company.legal_name']" />
    <x-field name="company_address" type="textarea" label="Address" :value="$values['company.address']" rows="2" />
    <x-field name="company_governing_law" label="Governing law" :value="$values['company.governing_law']" placeholder="The laws of the Federal Republic of Nigeria" /></div>
  <div><button class="btn btn--primary" type="submit">Save settings</button></div>
</form>
@endsection
