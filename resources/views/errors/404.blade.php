<!DOCTYPE html>
<html lang="{{ str_replace("_","-",app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Page not found | {{ config("app.name") }}</title>
<link rel="stylesheet" href="/assets/css/core.css"><link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
<main class="err"><div>
<a class="brand" href="/" style="justify-content:center;margin-bottom:32px"><span class="brand__mark" aria-hidden="true">P</span><span>{{ config("app.name") }}</span></a>
<div class="err__code">404</div>
<h1 class="h2 mt16">Page not found</h1>
<p class="lead mt16" style="max-width:44ch;margin-inline:auto">We could not find that page. It may have moved or never existed.</p>
<p class="mt32"><a class="btn btn--primary btn--lg" href="/">Go to the homepage</a></p>
</div></main>
</body>
</html>
