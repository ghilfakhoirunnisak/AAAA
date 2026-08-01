@extends('internal/layouts/template')

@section('content')
    <div class="container-fluid">
        @include('internal.dashboard.partials.welcome-card')
        @include('internal.dashboard.' . $partial)
    </div>
@endsection

@section('scripts')
    <!-- Chart piety plugin files -->
    <script src="{{ asset('assets3/vendor/peity/jquery.peity.min.js') }}"></script>

    <!-- Apex Chart -->
    <script src="{{ asset('assets3/vendor/apexchart/apexchart.js') }}"></script>

    <!-- Chartist -->
    <script src="{{ asset('assets3/vendor/chartist/js/chartist.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js') }}"></script>

    <!-- Flot -->
    <script src="{{ asset('assets3/vendor/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets3/vendor/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('assets3/vendor/flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('assets3/vendor/flot-spline/jquery.flot.spline.min.js') }}"></script>

    <!-- Chart sparkline plugin files -->
    <script src="{{ asset('assets3/vendor/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/sparkline-init.js') }}"></script>

    <!-- Piety init -->
    <script src="{{ asset('assets3/js/plugins-init/piety-init.js') }}"></script>

    <!-- Widget Init file -->
    <script src="{{ asset('assets3/js/plugins-init/widgets-script-init.js') }}"></script>

    <!-- Dashboard 1 -->
    <script src="{{ asset('assets3/js/dashboard/dashboard-1.js') }}"></script>
@endsection
