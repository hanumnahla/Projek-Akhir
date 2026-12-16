<div class="col-lg-4 col-md-6">
    <div class="product mb-40">
        <div class="product__img">
            <a href="{{ url('/detail-event?id=' . $e['id']) }}">
                <img src="{{ asset($e['gambar'] ?? 'landing/assets/img/event-default.png') }}"
                    alt="{{ $e['judul'] ?? 'Poster Event' }}"
                    style="width:100%!important;height:240px!important;object-fit:cover;display:block;">
            </a>

            <div class="product-action text-center">
                <a href="{{ url('/detail-event?id=' . $e['id']) }}">Detail Event</a>
            </div>
        </div>

        <div class="product__content text-center pt-30">
            <span class="pro-cat">
                <a href="{{ url('/events?kategori=' . urlencode($e['kategori'])) }}">
                    {{ $e['kategori'] }}
                </a>
            </span>

            <h4 class="pro-title">
                <a href="{{ url('/detail-event?id=' . $e['id']) }}">
                    {{ $e['judul'] }}
                </a>
            </h4>

            <p class="mb-10">
                <i class="far fa-calendar-alt"></i>
                {{ \Carbon\Carbon::parse($e['tanggal'])->translatedFormat('d M Y') }}
                &bull; {{ $e['jam'] }} WIB
            </p>

            <p>
                <i class="fal fa-map-marker-alt"></i> {{ $e['kota'] }}
            </p>

            <div class="price">
                <span>
                    {{ $e['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($e['harga'], 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
</div>
