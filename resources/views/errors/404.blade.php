@extends('layouts.site')

@section('meta')
<title>Page not found | TechSate Technologies</title><meta name="description" content="The page you requested could not be found."><meta name="theme-color" content="#071836"><meta property="og:title" content="Page not found | TechSate Technologies"><meta property="og:description" content="The page you requested could not be found."><meta property="og:type" content="website"><meta property="og:site_name" content="TechSate Technologies"><meta name="twitter:card" content="summary_large_image"><link rel="canonical" href="https://www.techsate.com/404.html"><meta property="og:image" content="https://www.techsate.com/assets/img/og-image.png"><meta property="og:url" content="https://www.techsate.com/404.html">
@endsection

@section('content')
<main id="main"><section class="nf"><div class="container"><div class="big grad">404</div><h2 style="margin-top:10px">This page took a different route.</h2><p class="lead2" style="margin:0 auto 28px">The page may have moved or the link may be incorrect.</p><a class="btn btn-primary" href="{{ url('index.html') }}">Back to homepage <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div></section></main>
@endsection
