@extends('layouts.app')

@section('title', 'Maison Mocha Pâtisserie - Tiệm Bánh Ngọt Thủ Công')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hero-star-trail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hero-editorial.css') }}">
@endsection

@section('content')
<main>
    <!-- HERO SECTION -->
    @php
        $heroSlides = [
            ['title' => ['SWEET', 'MOMENTS'], 'asset' => 'strawberry', 'garnish' => 'berry', 'name' => 'Bánh kem dâu',
             'alt' => 'Bánh kem nhiều lớp phủ dâu đỏ, ảnh tách nền từ bộ ảnh của tiệm',
             'details' => [['Dâu & kem', 'Vị dâu chín ngọt hòa cùng lớp kem mềm mịn.'], ['Từng lớp bánh', 'Cốt bánh mềm ẩm xen kẽ kem mịn đầy tinh tế.'], ['Khoảnh khắc ngọt ngào', 'Một chút dịu dàng cho ngày thêm đáng nhớ.']]],
            ['title' => ['CHOCOLATE', 'DREAMS'], 'asset' => 'chocolate', 'garnish' => 'chocolate', 'name' => 'Bánh chocolate',
             'alt' => 'Bánh chocolate nhiều lớp, phủ chocolate chảy và hạt trang trí',
             'details' => [['Chocolate', 'Lớp phủ óng mượt, sắc nâu ấm áp.'], ['Tầng bánh mềm', 'Kết cấu nhiều lớp đầy cuốn hút.'], ['Khoảnh khắc sẻ chia', 'Một chiếc bánh cho những người thương.']]],
            ['title' => ['LITTLE', 'DELIGHTS'], 'asset' => 'donut', 'garnish' => 'candy', 'name' => 'Donut hồng',
             'alt' => 'Bộ bánh donut phủ đường hồng cùng cốm màu, nền trong suốt',
             'details' => [['Sắc hồng dịu ngọt', 'Lớp phủ hồng cùng những hạt cốm màu.'], ['Nhỏ xinh, vui mắt', 'Những vòng bánh tròn đầy đáng yêu.'], ['Niềm vui bé nhỏ', 'Thêm một chút ngọt ngào cho buổi trà.']]],
            ['title' => ['MADE WITH', 'LOVE'], 'asset' => 'handcrafted', 'garnish' => 'almond', 'name' => 'Bánh cuộn thủ công',
             'alt' => 'Bánh cuộn phủ kem, caramel và hạnh nhân từ ảnh sản phẩm hiện có',
             'details' => [['Caramel & hạnh nhân', 'Lớp phủ vàng nâu cùng hạt hạnh nhân.'], ['Dấu ấn thủ công', 'Những đường kem mềm, tự nhiên.'], ['Làm bằng yêu thương', 'Một chút chăm chút trong từng chiếc bánh.']]],
        ];
    @endphp
    <section class="hero romantic-hero" data-romantic-hero data-star-trail aria-label="Bộ sưu tập bánh Maison Mocha" aria-roledescription="carousel">
        <div class="romantic-hero__stage">
            <div class="romantic-hero__slides">
                @foreach($heroSlides as $i => $slide)
                    <div class="romantic-slide {{ $i === 0 ? 'is-active' : '' }}" data-slide="{{ $i }}" data-name="{{ $slide['name'] }}" @if($i !== 0) hidden @endif>
                        <div class="romantic-slide__headline" aria-hidden="true"><span>{{ $slide['title'][0] }}</span> <span>{{ $slide['title'][1] }}</span></div>
                        <figure class="romantic-slide__product">
                            <img src="{{ asset('assets/hero/' . $slide['asset'] . '.webp') }}" alt="{{ $slide['alt'] }}" width="1254" height="1254" decoding="async" @if($i === 0) fetchpriority="high" @endif>
                        </figure>
                        <div class="romantic-slide__garnishes" aria-hidden="true">
                            @for($g = 0; $g < 3; $g++)
                                <img src="{{ asset('assets/hero/garnish-' . $slide['garnish'] . '.webp') }}" width="96" height="96" alt="" decoding="async" draggable="false">
                            @endfor
                        </div>
                        <div class="romantic-slide__details">
                            @foreach($slide['details'] as $j => $detail)
                                <div class="romantic-slide__detail" style="--detail-order: {{ $j }}"><span class="romantic-slide__detail-number">0{{ $j + 1 }}</span><div><h2>{{ $detail[0] }}</h2><p>{{ $detail[1] }}</p></div></div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="romantic-hero__copy">
                <p class="romantic-hero__eyebrow">BÁNH NGỌT THỦ CÔNG KIỂU PHÁP</p>
                <h1>Ngọt ngào vừa đủ,<br>tinh tế đến từng lớp bánh.</h1>
                <p>Những chiếc bánh thủ công được chuẩn bị mỗi ngày với sự chỉn chu trong hương vị và hình thức. Maison Mocha mang đến những khoảnh khắc nhẹ nhàng, ấm áp và đầy cảm hứng.</p>
                <div class="romantic-hero__links">
                    <a href="{{ route('menu') }}" class="romantic-hero__primary">Khám phá bộ sưu tập <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('about') }}" class="romantic-hero__story">Về Maison Mocha</a>
                </div>
            </div>
            <div class="romantic-hero__shadow" aria-hidden="true"></div>
            <div class="romantic-hero__selector" role="group" aria-label="Chọn bánh nổi bật">
                @foreach($heroSlides as $i => $slide)
                    <button type="button" class="romantic-hero__thumb" data-hero-select="{{ $i }}" aria-label="{{ $slide['title'][0] . ' ' . $slide['title'][1] }} — {{ $slide['name'] }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" title="{{ $slide['name'] }}">
                        <img src="{{ asset('assets/hero/' . $slide['asset'] . '.webp') }}" width="64" height="64" alt="" decoding="async">
                        <span>{{ $slide['name'] }}</span>
                    </button>
                @endforeach
            </div>
            <div class="romantic-hero__playback"><span data-hero-count>01 / 04</span><button type="button" data-hero-autoplay aria-label="Dừng tự động chuyển slide" title="Dừng tự động chuyển slide"><span data-hero-play-icon aria-hidden="true">Ⅱ</span></button></div>
            <p class="romantic-hero__status" data-hero-status role="status" aria-live="polite"></p>
        </div>
    </section>

    <!-- FEATURED CATEGORIES SECTION -->
    <section class="categories section" id="categories">
        <div class="container">
            <div class="section-heading">
                <h2>Danh mục được yêu thích</h2>
                <p>Từ bánh kem, mousse đến bánh quy thủ công, mỗi danh mục đều dành cho những dịp ngọt ngào và đáng nhớ.</p>
            </div>

            <div class="category-grid" id="categoryContainer">
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Đang tải danh mục bánh...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS SECTION -->
    <section class="products section">
        <div class="container">
            <div class="section-heading product-heading">
                <div>
                    <p class="eyebrow">NGỌT NGÀO MỖI NGÀY</p>
                    <h2>Những lựa chọn nổi bật hôm nay</h2>
                    <p>Tuyển chọn những chiếc bánh với hương vị tinh tế, để mỗi phút giây thưởng thức thêm trọn vẹn.</p>
                </div>
                <a href="{{ route("menu") }}" class="btn btn-outline btn-sm">Xem toàn bộ sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="product-grid" id="productContainer">
                <div class="loading-spinner" style="grid-column: 1 / -1;">
                    <div class="spinner"></div>
                    <p>Đang tải danh sách bánh tươi mới...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BRAND STORY SECTION -->
    <section class="story section" id="story">
        <div class="container story-grid">
            <div class="story-image image-frame">
                
            <img src="{{ asset('assets/theShop.png') }}"
     alt="Cửa hàng bánh ngọt Maison Mocha Pâtisserie">

            </div>
            
        <div class="story-copy">
            <p class="eyebrow">VỀ CHÚNG TÔI</p>

            <h2>
                <b>Một góc nhỏ,</b>
                <b style="color: #88654E;">
                    ngàn khoảnh khắc ngọt ngào
                </b>
            </h2>

            <p>
                Maison Mocha ra đời từ niềm yêu thích những chiếc bánh
                thủ công và mong muốn tạo nên một không gian ấm áp,
                nơi mọi người có thể tìm thấy niềm vui từ những điều giản dị.
            </p>

            <p>
                Lấy cảm hứng từ nghệ thuật làm bánh Pháp,
                chúng tôi chăm chút từng hương vị, kết hợp nguyên liệu
                được tuyển chọn cùng sự sáng tạo để mang đến những
                chiếc bánh vừa đẹp mắt, vừa trọn vẹn vị ngon.
            </p>

            <p>
                Với Maison Mocha, mỗi chiếc bánh không chỉ là món
                tráng miệng mà còn là cách gửi gắm yêu thương
                và lưu giữ những khoảnh khắc đáng nhớ.
            </p>

            <a href="{{ route('about') }}" class="btn btn-primary">
                Khám phá Maison Mocha
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        </div>
    </section>

    <!-- COLLECTION BANNER -->
    <section class="feature-banner">
        <div class="container feature-grid">
            <div>
                <p class="eyebrow">BỘ SƯU TẬP MÙA THU</p>
                <h2><b>Mùa Trung Thu – Trọn Vẹn Hương Vị Đoàn Viên</b></h2>
                <p>Trung Thu – mùa của trăng tròn, sum vầy và những khoảnh khắc ấm áp bên gia đình. Khám phá bộ sưu tập bánh Trung Thu đặc biệt với lớp vỏ mềm thơm, nhân bánh tinh tế và hương vị đậm đà, được chăm chút để trao gửi những lời chúc đoàn viên, yêu thương và hạnh phúc đến những người thân yêu.</p>
                <a href="{{ route("menu") }}" class="btn btn-dark">Thưởng thức ngay</a>
            </div>
            <div class="feature-image image-frame">
                <img src="{{ asset("assets/") }}/bttt02_3.png" alt="Tiệc trà chiều Hoàng Gia">
            </div>
        </div>
    </section>

    <!-- QUALITY COMMITMENTS -->
    <section class="quality section">
        <div class="container">
            <div class="title-line">
                <h2><b>Bảo chứng chất lượng vàng</b></h2>
                <span></span>
            </div>

            <div class="quality-list">
                <div class="quality-item">
                    <span>1</span>
                    <div>
                        <strong><b>Nguyên liệu tuyển chọn 100%</b></strong>
                        <p>Bơ Pháp cao cấp, socola Bỉ và trái cây tươi được nhập khẩu chính ngạch mỗi ngày.</p>
                    </div>
                </div>
                <div class="quality-item">
                    <span>2</span>
                    <div>
                        <strong><b>Mẻ bánh tươi nướng mới mỗi sáng</b></strong>
                        <p>Không bánh cũ, không chất bảo quản, giữ trọn hương vị nguyên bản thơm ngon nhất.</p>
                    </div>
                </div>
                <div class="quality-item">
                    <span>3</span>
                    <div>
                        <strong><b>Thợ làm bánh lành nghề &amp; Tâm huyết</b></strong>
                        <p>Đội ngũ nghệ nhân bánh được đào tạo bài bản, nâng niu từng chi tiết nhỏ nhất.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="why-us section">
        <div class="container">
            <div class="section-heading">
                <h2>Vì sao chọn Maison Mocha?</h2>
                <p><i>Quy trình làm bánh bằng cả trái tim, chú trọng nhất trải nghiệm của bạn.</i></p>
            </div>

            <div class="why-grid">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-hand-sparkles"></i></span>
                    <h3>Nghệ thuật thủ công</h3>
                    <p>Mỗi chiếc bánh là một tác phẩm được nhào nặn tỉ mỉ, đong đầy tâm huyết.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-leaf"></i></span>
                    <h3>Nguyên vị tự nhiên</h3>
                    <p>Độ ngọt thanh nhẹ, không ngấy, bảo vệ sức khỏe và hương vị tự nhiên.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-truck-fast"></i></span>
                    <h3>Giao hàng an toàn</h3>
                    <p>Đội ngũ giao hàng chuyên nghiệp, bảo quản lạnh giữ nguyên dáng bánh.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-gift"></i></span>
                    <h3>Hộp quà sang trọng</h3>
                    <p>Bao bì tinh tế, lãng mạn thích hợp làm quà tặng cho những người thân yêu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter">
        <div class="container">
            <h2><b>Nhận tin ngọt ngào</b></h2>
            <p><i>Đăng ký email để nhận thông báo sớm nhất về các đợt bánh giới hạn và ưu đãi đặc biệt!</i></p>
            <form id="newsletterForm">
                <input type="email" placeholder="Nhập email của bạn tại đây..." required>
                <button type="submit" class="btn btn-primary"><b>Đăng ký nhận tin</b></button>
            </form>
        </div>
    </section>
</main>


@endsection

@section('scripts')
    <script src="{{ asset('js/home.js') }}"></script>
    <script src="{{ asset('js/hero-editorial.js') }}"></script>
@endsection
