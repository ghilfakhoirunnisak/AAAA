<!-- Awal Javascript-->
<!--**********************************
        Scripts
    ***********************************-->
<script src="{{ asset('assets3/vendor/global/global.min.js') }}"></script>
<script src="{{ asset('assets3/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('assets3/vendor/chart-js/chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets3/vendor/owl-carousel/owl.carousel.js') }}"></script>

<script src="{{ asset('assets3/js/custom.min.js') }}"></script>
<script src="{{ asset('assets3/js/deznav-init.js') }}"></script>
<!-- <script src="{{ asset('assets3/js/demo.js') }}"></script> -->

<script>
	function carouselReview() {
		/*  testimonial one function by = owl.carousel.js */
		jQuery('.testimonial-one').owlCarousel({
			loop: true,
			margin: 10,
			autoplay: true,
			nav: false,
			center: true,
			rtl: true,
			dots: false,
			navText: ['<i class="fas fa-caret-left"></i>', '<i class="fas fa-caret-right"></i>'],
			responsive: {
				0: {
					items: 2
				},
				400: {
					items: 3
				},
				700: {
					items: 5
				},
				991: {
					items: 6
				},

				1200: {
					items: 4
				},
				1600: {
					items: 5
				}
			}
		})
	}

	jQuery(document).ready(function () {
		jQuery('#preloader').fadeOut(500);
		jQuery('#main-wrapper').addClass('show');
		setTimeout(function () {
			carouselReview();

		}, 1000);

		// Mematikan warna biru pada menu Dashboard saat menu utama lain diklik
		jQuery('.metismenu > li').on('click', function() {
			if (jQuery(this).index() !== 0) {
				jQuery('.metismenu > li').first().removeClass('mm-active active').find('a').removeClass('mm-active active');
			}
		});
	});



</script>
@yield('scripts')
<!-- Akhir Javascript-->