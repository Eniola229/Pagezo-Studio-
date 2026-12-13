@extends('layouts.app')
@section('title', __('Projects'))
@section('content')
<div class="page-head"><div><h1>{{ __('Projects') }}</h1><p class="muted">{{ __('Everything you create is saved here.') }}</p></div></div>
<div class="card"><x-empty icon="folder" :title="__('No projects yet')" :text="__('Projects appear here once you start creating with the tools.')"><a class="btn btn--primary mt16" href="{{ route('app.tools.index', [], false) }}">{{ __('Explore tools') }}</a></x-empty></div>
@endsection
