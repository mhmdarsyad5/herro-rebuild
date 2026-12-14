@php
    $domain = 'https://herro.co.id';
    $path = ltrim(request()->path(), '/');
    $canonicalUrl = $domain . ($path !== '' ? '/' . $path : '/');

    $page = (int) request()->query('page', 1);
    if ($page > 1) {
        $canonicalUrl .= '?page=' . $page;
    }
@endphp
<link rel="canonical" href="{{ $canonicalUrl }}" />
