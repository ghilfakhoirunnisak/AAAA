<!DOCTYPE html>
<html lang="en">


<!-- Awal Header -->
@include('internal/layouts/meta-header')
<!-- Akhir Header -->

<body>

	<!-- Preloader start -->
	@include('internal/layouts/preloader')
	<!-- Preloader end -->


	<!-- Main wrapper start -->
	<div id="main-wrapper">

		<!-- Nav header start/Awal Logo Atas Kiri -->
		@include('internal/layouts/logo-kiri-menu')
		<!-- Nav header end/Akhir Logo Atas Kiri -->

		<!-- Chat box start/Awal Isi chat Menu Atas -->
		@include('internal/layouts/isi-chat-atas')
		<!-- Chat box End/Akhir Isi chat Menu Atas -->

		<!-- Header start/Menu Atas -->
		@include('internal/layouts/header')
		<!-- Header end ti-comment-alt/Akhir Menu Atas -->

		<!-- Sidebar start/Menu Kiri -->
		@include('internal/layouts/menu-kiri')
		<!-- Sidebar end/Akhir Menu Kiri -->

		<!-- Content body start/Awal Content -->
		<div class="content-body default-height">
			<!-- row -->
			@yield('content')
		</div>
		<!-- Content body end/Akhir Content -->

		<!-- Footer start/Awal Menu Bawah -->
		@include('internal/layouts/footer')
		<!-- Footer end/Akhir Menu Bawah -->


	</div>
	<!-- Main wrapper end -->

	<!-- Scripts/Awal Java Scripts -->
	@include('internal/layouts/meta-footer')
</body>


<!-- Mirrored from mophy.dexignzone.com/xhtml/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 14 Sep 2024 00:46:46 GMT -->

</html>