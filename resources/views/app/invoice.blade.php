<!doctype html>
<html lang="{{ app()->getLocale() }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>{{ $invoice->number }}</title>
<link rel="stylesheet" href="{{ pz_asset('css/core.css') }}">
<style>body{background:#fff;color:#111}.inv{max-width:760px;margin:32px auto;padding:0 20px}.inv table{width:100%;border-collapse:collapse}.inv td,.inv th{padding:10px 8px;border-bottom:1px solid #e5e5e5;text-align:left}.inv .r{text-align:right}@media print{.noprint{display:none}}</style>
</head><body><div class="inv">
  <div class="noprint" style="text-align:right;margin-bottom:12px"><button class="btn btn--primary" data-print>{{ __('Print or save as PDF') }}</button></div>
  <h1>{{ __('Invoice') }} {{ $invoice->number }}</h1>
  <p>{{ brand()->name() }}<br>{{ __('Issued') }}: {{ $invoice->issued_at->format('j M Y') }}</p>
  <p><strong>{{ __('Billed to') }}</strong><br>{{ $invoice->billed_to['name'] ?? '' }}<br>{{ $invoice->billed_to['email'] ?? '' }}<br>{!! nl2br(e($invoice->billed_to['address'] ?? '')) !!}@if(!empty($invoice->billed_to['tax_id']))<br>{{ __('Tax ID') }}: {{ $invoice->billed_to['tax_id'] }}@endif</p>
  <table><thead><tr><th>{{ __('Description') }}</th><th class="r">{{ __('Amount') }}</th></tr></thead><tbody>
    @foreach($invoice->lines as $l)<tr><td>{{ $l['description'] }}</td><td class="r">{{ app(\App\Services\CurrencyService::class)->money()->format((int) $l['amount_minor'], $invoice->currency, false) }}</td></tr>@endforeach
    <tr><td><strong>{{ __('Total paid') }}</strong></td><td class="r"><strong>{{ app(\App\Services\CurrencyService::class)->money()->format($invoice->amount_minor, $invoice->currency, false) }}</strong></td></tr>
  </tbody></table>
</div><script src="{{ pz_asset('js/pagezo.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script></body></html>
