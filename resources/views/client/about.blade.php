
@extends('layouts.app')

@section('title', 'Về Chúng Tôi | Maison Mocha Pâtisserie')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endsection

@section('content')
<main class="about-page">

    <!-- GIỚI THIỆU -->
    <section class="about-hero">
        <div class="container">
            <p class="eyebrow">VỀ MAISON MOCHA</p>
            <h1>Hương vị của những khoảnh khắc</h1>
            <p class="about-subtitle">
                Một góc nhỏ ấm áp, nơi mỗi chiếc bánh thủ công
                mang đến niềm vui giản dị trong ngày.
            </p>
        </div>
    </section>

    <!-- CÂU CHUYỆN THƯƠNG HIỆU -->
    <section class="section story-detail">
        <div class="container grid-2-col">

            <div class="image-frame">
                <img src="{{ asset('assets/theShop.png') }}"
                     alt="Mặt tiền tiệm bánh Maison Mocha Pâtisserie"
                     loading="lazy">
            </div>

            <div class="story-content">
                <p class="eyebrow">CÂU CHUYỆN CỦA CHÚNG TÔI</p>

                <h2>
                    Một góc nhỏ, ngàn khoảnh khắc ngọt ngào
                </h2>

                <p>
                    Maison Mocha bắt đầu từ niềm yêu thích những
                    chiếc bánh thủ công và mong muốn tạo nên
                    một không gian gần gũi, nơi mọi người có
                    thể thưởng thức hương vị mình yêu thích.
                </p>

                <p>
                    Lấy cảm hứng từ phong cách bánh ngọt Pháp
                    và sắc nâu ấm của cà phê, chúng tôi chăm
                    chút từng chiếc bánh để mỗi lần ghé tiệm
                    đều trở thành một khoảnh khắc dễ chịu
                    và đáng nhớ.
                </p>
            </div>

        </div>
    </section>

    <!-- GIÁ TRỊ CỦA CHÚNG TÔI -->
    <section class="section philosophy">
        <div class="container">

            <div class="section-heading">
                <p class="eyebrow">
                    ĐIỀU CHÚNG TÔI TRÂN TRỌNG
                </p>

                <h2>Chăm chút từ những điều nhỏ nhất</h2>

                <p>
                    Ba điều tạo nên nét riêng của Maison Mocha.
                </p>
            </div>

            <div class="philosophy-grid">

                <div class="philosophy-card">
                    <span class="philo-num">01</span>
                    <h3>Nguyên liệu được chọn lọc</h3>
                    <p>
                        Ưu tiên nguyên liệu phù hợp để giữ
                        hương vị hài hòa trong từng loại bánh.
                    </p>
                </div>

                <div class="philosophy-card">
                    <span class="philo-num">02</span>
                    <h3>Chăm chút thủ công</h3>
                    <p>
                        Từ khâu chuẩn bị đến trang trí,
                        mỗi công đoạn đều được thực hiện cẩn thận.
                    </p>
                </div>

                <div class="philosophy-card">
                    <span class="philo-num">03</span>
                    <h3>Niềm vui sẻ chia</h3>
                    <p>
                        Những chiếc bánh dành cho buổi gặp gỡ,
                        lời chúc và khoảnh khắc bên người thân.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- QUY TRÌNH LÀM BÁNH ĐƠN GIẢN -->
    <section class="section process"
             aria-label="Quy trình làm bánh">

        <div class="container">

            <div class="section-heading">
                <p class="eyebrow">QUY TRÌNH CỦA CHÚNG TÔI</p>

                <h2>Bốn bước để hoàn thiện chiếc bánh</h2>

                <p>
                    Quy trình được trình bày đơn giản,
                    dễ hiểu.
                </p>
            </div>

            <div class="process-steps">

                <!-- BƯỚC 1 -->
                <div class="step-item">
                    <div class="step-circle">01</div>

                    <h4>Chọn nguyên liệu</h4>

                    <p>
                        Chọn nguyên liệu phù hợp
                        với từng công thức.
                    </p>
                </div>

                <!-- BƯỚC 2 -->
                <div class="step-item">
                    <div class="step-circle">02</div>

                    <h4>Chuẩn bị bánh</h4>

                    <p>
                        Trộn bột, chuẩn bị kem
                        và tạo hình bánh.
                    </p>
                </div>

                <!-- BƯỚC 3 -->
                <div class="step-item">
                    <div class="step-circle">03</div>

                    <h4>Nướng bánh</h4>

                    <p>
                        Điều chỉnh nhiệt độ và
                        thời gian nướng phù hợp.
                    </p>
                </div>

                <!-- BƯỚC 4 -->
                <div class="step-item">
                    <div class="step-circle">04</div>

                    <h4>Hoàn thiện</h4>

                    <p>
                        Trang trí, kiểm tra và
                        đóng gói trước khi giao.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- KHÁM PHÁ SẢN PHẨM -->
    <section class="newsletter"
             style="background:var(--sage-dark);">

        <div class="container">

            <h2>
                Thêm một chút ngọt ngào cho ngày của bạn
            </h2>

            <p>
                Khám phá những chiếc bánh được Maison Mocha
                chuẩn bị cho các dịp đáng nhớ.
            </p>

            <a href="{{ route('menu') }}"
               class="btn btn-primary btn-lg"
               style="background:var(--cream);
                      color:var(--text-main);">

                Xem bộ sưu tập bánh
                <span>→</span>
            </a>

        </div>
    </section>

</main>
@endsection

@section('scripts')
    <script src="{{ asset('js/about.js') }}"></script>
@endsection
