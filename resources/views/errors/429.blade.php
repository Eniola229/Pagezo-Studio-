<!DOCTYPE html>
<html lang="{{ str_replace("_","-",app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Slow down a little | {{ config("app.name") }}</title>
<link rel="stylesheet" href="/assets/css/core.css"><link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
<main class="err"><div>
<a class="brand" href="/" style="justify-content:center;margin-bottom:32px"><span class="brand__mark" aria-hidden="true">P</span><span>{{ config("app.name") }}</span></a>
<div class="err__code">429</div>
<h1 class="h2 mt16">Slow down a little</h1>
<p class="lead mt16" style="max-width:44ch;margin-inline:auto">Too many requests in a short time. Please wait a moment and try again.</p>
<p class="mt32"><a class="btn btn--primary btn--lg" href="/">Go to the homepage</a></p>
</div></main>
</body>
</html>
