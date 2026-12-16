{{-- Modernizr --}}
<script src="{{ asset('landing/assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>

{{-- jQuery --}}
<script src="{{ asset('landing/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>

{{-- Popper & Bootstrap --}}
<script src="{{ asset('landing/assets/js/popper.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/bootstrap.min.js') }}"></script>

{{-- Navigation & Slider --}}
<script src="{{ asset('landing/assets/js/one-page-nav-min.js') }}"></script>
<script src="{{ asset('landing/assets/js/slick.min.js') }}"></script>

{{-- AJAX Form --}}
<script src="{{ asset('landing/assets/js/ajax-form.js') }}"></script>

{{-- Animation & Parallax --}}
<script src="{{ asset('landing/assets/js/paroller.js') }}"></script>
<script src="{{ asset('landing/assets/js/wow.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/parallax.min.js') }}"></script>

{{-- Counter & Countdown --}}
<script src="{{ asset('landing/assets/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/jquery.counterup.min.js') }}"></script>

{{-- Plugins --}}
<script src="{{ asset('landing/assets/js/element-in-view.js') }}"></script>
<script src="{{ asset('landing/assets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('landing/assets/js/jquery.scrollUp.min.js') }}"></script>

{{-- Main Javascript --}}
<script src="{{ asset('landing/assets/js/main.js') }}"></script>

{{-- Dropdown Akun --}}
<script>
    (function() {
        var toggle = document.getElementById('akun-toggle');
        var menu = document.getElementById('akun-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var buka = menu.classList.toggle('show');
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');

            menu.style.right = '0px';

            if (buka) {
                var r = menu.getBoundingClientRect();
                var lebih = r.right - (document.documentElement.clientWidth - 16);
                if (lebih > 0) menu.style.right = lebih + 'px';
            }
        });

        document.addEventListener('click', function(e) {
            if (!menu.contains(e.target)) {
                menu.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>

</body>

</html>