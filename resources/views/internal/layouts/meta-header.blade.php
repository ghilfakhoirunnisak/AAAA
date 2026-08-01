<head>
    <!--Title-->
    <title>E-OSCE UNUJA</title>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets3/images/unuja.png') }}">
    <base href="{{ asset('') }}">
    <link href="{{ asset('assets3/vendor/jqvmap/css/jqvmap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets3/vendor/chartist/css/chartist.min.css') }}">
    <!-- Vectormap -->
    <link href="{{ asset('assets3/vendor/jqvmap/css/jqvmap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/owl-carousel/owl.carousel.css') }}" rel="stylesheet">
    @yield('styles')
    <link class="main-css" href="{{ asset('assets3/css/style.css') }}" rel="stylesheet">
    <style>
        /* Fix theme bug where bootstrap-select renders over SweetAlert's hidden select element */
        .swal2-container .bootstrap-select {
            display: none !important;
        }
    </style>
</head>
