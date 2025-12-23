<link rel="manifest" href="{{ asset('manifest.json') }}">

<meta name="theme-color" content="#FF2A6D">

<meta name="mobile-web-app-capable" content="yes">
<meta name="application-name" content="Festify">
<link rel="icon" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
<link rel="icon" sizes="512x512" href="{{ asset('images/icons/icon-512x512.png') }}">

<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="Festify">
<link rel="apple-touch-icon" href="{{ asset('images/icons/icon-512x512.png') }}">

<meta name="msapplication-TileColor" content="#FF2A6D">
<meta name="msapplication-TileImage" content="{{ asset('images/icons/icon-512x512.png') }}">

<script type="text/javascript">
    // Initialize the service worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js', {
            scope: '.'
        }).then(function (registration) {
            // Registration was successful
            console.log('Laravel PWA: ServiceWorker registration successful with scope: ', registration.scope);
        }, function (err) {
            // registration failed :(
            console.log('Laravel PWA: ServiceWorker registration failed: ', err);
        });
    }
</script>