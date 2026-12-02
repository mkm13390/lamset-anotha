@extends('layouts.store')
@php
$replace = [
    '{business_name}' => config('storefront.legal.business_name'),
    '{commercial_registration}' => config('storefront.legal.commercial_registration'),
    '{license_number}' => config('storefront.legal.license_number'),
    '{whatsapp}' => config('storefront.brand.whatsapp'),
    '{instagram}' => config('storefront.brand.instagram'),
];
$fill = fn (string $text) => strtr($text, $replace);
@endphp
@section('title', $doc['title'].' | لمسة أنوثة')
@push('styles')
<style>
.legal-page{padding:44px 0 80px;background:#fff;color:#171717;font-family:inherit}
.legal-box{max-width:850px;margin:auto;border:1px solid #e3e5e8;border-radius:20px;padding:30px;line-height:2}
.legal-box h1{margin-top:0}
.legal-box h2{font-size:18px;margin:22px 0 6px}
.legal-box p{margin:0 0 8px;color:#444}
.legal-updated{color:#777;font-size:13px}
</style>
@endpush
@section('content')
<section class="legal-page"><div class="sf-container">
<div class="legal-box">
<h1>{{ $doc['title'] }}</h1>
<p class="legal-updated">آخر تحديث: {{ $doc['updated'] }}</p>
@foreach($doc['sections'] as $section)
<h2>{{ $section['heading'] }}</h2>
@foreach($section['paragraphs'] as $paragraph)
<p>{{ $fill($paragraph) }}</p>
@endforeach
@endforeach
</div>
</div></section>
@endsection
