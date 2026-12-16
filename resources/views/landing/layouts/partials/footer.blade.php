<!-- footer -->
<footer class="footer-bg footer-p" style="background-image:url(img/footer_bg_img.jpg);background-size: cover;">

    <div class="footer-top">
        <div class="container pt-120 pb-30">
            <div class="row">

                <!-- Tentang platform -->
                <div class="col-lg-3 col-md-12 mb-40">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('landing/assets/img/harkit.png') }}" alt="Eventes" class="mb-30">
                    </a>
                    <p class="text-white mb-30">
                        Temukan event seru, mulai dari seminar, workshop, kompetisi,
                        hingga hiburan. Daftar dengan mudah dan simpan tiketmu secara online.
                    </p>
                </div>

                <div class="col-lg-2 col-6 mb-40">
                    <h5 class="text-white mb-3">Tentang Harkit.id</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/about') }}" class="text-white">Tentang Kami</a></li>
                        <li class="mb-2"><a href="{{ url('/blog') }}" class="text-white">Blog</a></li>
                        <li class="mb-2"><a href="{{ url('/contact') }}" class="text-white">Kontak</a></li>
                        <li class="mb-2"><a href="{{ url('/events') }}" class="text-white">Jelajahi Event</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6 mb-40">
                    <h5 class="text-white mb-3">Peserta</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/register') }}" class="text-white">Daftar Akun</a></li>
                        <li class="mb-2"><a href="{{ url('/login') }}" class="text-white">Masuk</a></li>
                        <li class="mb-2"><a href="{{ url('/tiket') }}" class="text-white">Tiket Saya</a></li>
                        <li class="mb-2"><a href="{{ url('/status-pendaftaran') }}" class="text-white">Status
                                Pendaftaran</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6 mb-40">
                    <h5 class="text-white mb-3">Dukungan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/bantuan') }}" class="text-white">Pusat Bantuan</a></li>
                        <li class="mb-2"><a href="#" class="text-white">Syarat dan Ketentuan</a></li>
                        <li class="mb-2"><a href="#" class="text-white">Kebijakan Privasi</a></li>
                        <li class="mb-2"><a href="#" class="text-white">Kebijakan Cookies</a></li>
                    </ul>
                </div>

                <!-- Pembayaran & sosial media -->
                <div class="col-lg-3 col-md-12 mb-40">
                    <h5 class="text-white mb-3">Pilihan Pembayaran</h5>

                    <div class="d-flex flex-wrap align-items-center mb-30">

                        <img src="{{ asset('landing/assets/img/payment/qris.png') }}" alt="QRIS" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/bca.jpg') }}" alt="BCA" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/mandiri.png') }}" alt="Mandiri" width="65"
                            class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/bri.jpg') }}" alt="BRI" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/bni.jpg') }}" alt="BNI" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/btn.jpg') }}" alt="BTN" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/bsi.png') }}" alt="BSI" width="55" class="mr-2 mb-3">

                        <img src="{{ asset('landing/assets/img/payment/visa.png') }}" alt="VISA" width="55" class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/mastercard.jpg') }}" alt="Mastercard" width="55"
                            class="mr-2 mb-3">

                        <img src="{{ asset('landing/assets/img/payment/gopay.jpg') }}" alt="GoPay" width="55"
                            class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/shopeepay.png') }}" alt="ShopeePay" width="65"
                            class="mr-2 mb-3">

                        <img src="{{ asset('landing/assets/img/payment/indomaret.png') }}" alt="Indomaret" width="65"
                            class="mr-2 mb-3">
                        <img src="{{ asset('landing/assets/img/payment/alfamart.png') }}" alt="Alfamart" width="65"
                            class="mr-2 mb-3">

                    </div>
                </div>

                <h5 class="text-white mb-3">Ikuti Kami untuk Update</h5>
                <div>
                    <a href="#" class="text-white mr-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white mr-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white mr-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white mr-3"><i class="fab fa-youtube fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in fa-lg"></i></a>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="container pb-60">
        <div class="border-top border-secondary pt-4">
            <p class="text-white mb-0">Copyright &copy; 2026 Harkit.id. All Rights Reserved.</p>
        </div>
    </div>

</footer>
<!-- footer-end -->
