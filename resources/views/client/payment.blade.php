
@extends('layouts.app')

@section('title', 'Thanh Toán | Maison Mocha Bakery')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/payment.css') }}?v=16">

<style>
    /* KHU VỰC GIAO HÀNG MAISON MOCHA */
    .delivery-region-section {
        margin-top: 24px;
    }

    .delivery-region-title {
        display: block;
        margin-bottom: 12px;
        color: #674c3c;
        font-size: 14px;
        font-weight: 600;
    }

    .delivery-region-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .delivery-region-option {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 90px;
        padding: 15px;
        background: #fffcf9;
        border: 1px solid #e5d7cb;
        border-radius: 14px;
        color: #8b6854;
        text-align: left;
        font: inherit;
        cursor: pointer;
        transition: background .2s, border-color .2s;
    }

    .delivery-region-option:hover {
        border-color: #ad8870;
        background: #fbf4ee;
    }

    .delivery-region-option.active {
        background: #f5e9df;
        border: 2px solid #a67c62;
    }

    .delivery-region-option > i:first-child {
        font-size: 21px;
    }

    .delivery-region-option span {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 5px;
    }

    .delivery-region-option strong {
        color: #614635;
        font-size: 13px;
        font-weight: 600;
    }

    .delivery-region-option small {
        color: #9d897a;
        font-size: 11px;
    }

    .delivery-region-option .region-check {
        opacity: 0;
        color: #a67c62;
    }

    .delivery-region-option.active .region-check {
        opacity: 1;
    }

    .delivery-region-option:focus-visible {
        outline: 3px solid #c5a58f;
        outline-offset: 3px;
    }

    #deliveryRegionMessage {
        display: block;
        margin-top: 12px;
        color: #8b6854;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 520px) {
        .delivery-region-options {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')

<main class="payment-page">
    <div class="container">

        <!-- TIÊU ĐỀ -->
        <header class="payment-header">
            <p class="eyebrow">
                XÁC NHẬN & THANH TOÁN
            </p>

            <h1>Hoàn Tất Đặt Bánh</h1>

            <p class="payment-description">
                Kiểm tra thông tin nhận hàng và
                lựa chọn phương thức thanh toán.
            </p>
        </header>

        <form id="paymentForm" class="payment-layout">

            <!-- BÊN TRÁI -->
            <div class="payment-info-panel">

                <!-- THÔNG TIN NHẬN HÀNG -->
                <section class="checkout-card">

                    <div class="card-heading">
                        <div>
                            <span class="step-number">1</span>

                            <div>
                                <h2>Thông Tin Nhận Hàng</h2>

                                <p class="section-description">
                                    Thông tin được lấy từ tài khoản của bạn
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="edit-info-btn"
                            id="editInfoBtn"
                        >
                            <i class="fa-solid fa-pen"></i>
                            Chỉnh sửa
                        </button>
                    </div>

                    <!-- THÔNG TIN HIỂN THỊ -->
                    <div
                        id="customerInfoView"
                        class="customer-info-view"
                    >
                        <div class="customer-info-row">
                            <span>
                                <i class="fa-regular fa-user"></i>
                                Người nhận
                            </span>

                            <strong id="displayFullName">--</strong>
                        </div>

                        <div class="customer-info-row">
                            <span>
                                <i class="fa-solid fa-phone"></i>
                                Số điện thoại
                            </span>

                            <strong id="displayPhone">--</strong>
                        </div>

                        <div class="customer-info-row">
                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                Địa chỉ
                            </span>

                            <strong id="displayAddress">--</strong>
                        </div>
                    </div>

                    <!-- KHU VỰC GIAO HÀNG -->
                    <div class="form-group delivery-region-section">

                        <label class="delivery-region-title">
                            Khu vực giao hàng *
                        </label>

                        <input
                            type="hidden"
                            id="orderProvince"
                            name="orderProvince"
                            value=""
                        >

                        <div class="delivery-region-options">

                            <!-- TP.HCM -->
                            <button
                                type="button"
                                class="delivery-region-option"
                                data-region="HCM"
                                aria-pressed="false"
                            >
                                <i class="fa-solid fa-location-dot"></i>

                                <span>
                                    <strong>TP. Hồ Chí Minh</strong>
                                    <small>Hỗ trợ giao tận nơi</small>
                                </span>

                                <i class="fa-solid fa-circle-check region-check"></i>
                            </button>

                            <!-- NGOÀI TP.HCM -->
                            <button
                                type="button"
                                class="delivery-region-option"
                                data-region="OTHER"
                                aria-pressed="false"
                            >
                                <i class="fa-solid fa-map"></i>

                                <span>
                                    <strong>Khu vực khác</strong>
                                    <small>Chưa hỗ trợ giao hàng</small>
                                </span>

                                <i class="fa-solid fa-circle-check region-check"></i>
                            </button>

                        </div>

                        <small
                            id="deliveryRegionMessage"
                            role="status"
                        >
                            Maison Mocha hiện chỉ giao bánh
                            trong TP. Hồ Chí Minh.
                        </small>

                    </div>

                    <!-- FORM CHỈNH SỬA THÔNG TIN -->
                    <div
                        id="customerInfoForm"
                        class="customer-info-form hidden"
                    >
                        <div class="form-group">
                            <label for="orderFullName">
                                Họ và tên người nhận *
                            </label>

                            <input
                                type="text"
                                id="orderFullName"
                                class="form-control"
                                placeholder="Nguyễn Văn A"
                            >
                        </div>

                        <div class="form-group">
                            <label for="orderPhone">
                                Số điện thoại *
                            </label>

                            <input
                                type="tel"
                                id="orderPhone"
                                class="form-control"
                                placeholder="0987654321"
                            >
                        </div>

                        <div class="form-group">
                            <label for="orderAddress">
                                Địa chỉ nhận bánh *
                            </label>

                            <textarea
                                id="orderAddress"
                                class="form-control"
                                rows="3"
                                placeholder="Số nhà, đường, phường/xã, TP. Hồ Chí Minh"
                            ></textarea>
                        </div>

                        <div class="form-actions">
                            <button
                                type="button"
                                class="btn btn-light"
                                id="cancelEditBtn"
                            >
                                Hủy
                            </button>

                            <button
                                type="button"
                                class="btn btn-primary"
                                id="saveInfoBtn"
                            >
                                <i class="fa-solid fa-check"></i>
                                Lưu thông tin
                            </button>
                        </div>
                    </div>

                </section>

                <!-- GHI CHÚ ĐƠN HÀNG -->
                <section class="checkout-card">

                    <div class="card-heading">
                        <div>
                            <span class="step-number">2</span>

                            <div>
                                <h2>Ghi Chú Đơn Hàng</h2>

                                <p class="section-description">
                                    Yêu cầu riêng dành cho đơn bánh
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="orderNotes">
                            Ghi chú cho cửa hàng
                        </label>

                        <textarea
                            id="orderNotes"
                            class="form-control"
                            rows="3"
                            placeholder="Ví dụ: Giao lúc 18h, viết lời chúc lên bánh..."
                        ></textarea>
                    </div>

                </section>

                <!-- PHƯƠNG THỨC THANH TOÁN -->
                <section class="checkout-card">

                    <div class="card-heading">
                        <div>
                            <span class="step-number">3</span>

                            <div>
                                <h2>Phương Thức Thanh Toán</h2>

                                <p class="section-description">
                                    Chọn phương thức phù hợp với bạn
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="payment-methods">

                        <!-- COD -->
                        <label
                            class="method-option active"
                            id="methodCod"
                        >
                            <input
                                type="radio"
                                name="paymentMethod"
                                value="COD"
                                checked
                            >

                            <div class="method-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <div class="method-content">
                                <strong>
                                    Thanh toán khi nhận hàng
                                </strong>

                                <p>
                                    Thanh toán bằng tiền mặt
                                    cho shipper khi nhận bánh.
                                </p>
                            </div>

                            <i class="fa-solid fa-circle-check method-check"></i>
                        </label>

                        <!-- CHUYỂN KHOẢN ACB -->
                        <label
                            class="method-option"
                            id="methodBank"
                        >
                            <input
                                type="radio"
                                name="paymentMethod"
                                value="BANK"
                            >

                            <div class="method-icon">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>

                            <div class="method-content">
                                <strong>
                                    Chuyển khoản ngân hàng
                                </strong>

                                <p>
                                    Quét mã VietQR ACB -
                                    MAISON MOCHA BAKERY.
                                </p>
                            </div>

                            <i class="fa-solid fa-circle-check method-check"></i>
                        </label>

                    </div>

                </section>

            </div>

            <!-- TÓM TẮT ĐƠN HÀNG -->
            <aside class="checkout-card order-summary-panel">

                <div class="summary-title">
                    <h2>Đơn Bánh Của Bạn</h2>

                    <span id="paymentItemCount">
                        0 sản phẩm
                    </span>
                </div>

                <div
                    class="order-items-list"
                    id="paymentItemsList"
                ></div>

                <div class="summary-breakdown">

                    <!-- MÃ GIẢM GIÁ -->
                    <div class="voucher-box">

                        <div class="voucher-header-title">
                            <i class="fa-solid fa-ticket"></i>

                            <span>
                                Mã giảm giá / Ưu đãi
                            </span>
                        </div>

                        <div class="voucher-input-row">
                            <input
                                type="text"
                                id="discountCodeInput"
                                class="form-control voucher-input"
                                placeholder="Nhập mã ưu đãi (ví dụ: KM001)..."
                            >

                            <button
                                type="button"
                                id="applyVoucherBtn"
                                class="btn voucher-apply-btn"
                            >
                                Áp dụng
                            </button>
                        </div>

                        <div
                            id="voucherMessage"
                            class="voucher-message hidden"
                        ></div>

                        <div
                            id="availableVouchersList"
                            class="available-vouchers-list"
                        ></div>

                    </div>

                    <!-- TỔNG TIỀN HÀNG -->
                    <div class="summary-row">
                        <span>Tổng tiền hàng</span>

                        <span id="paySubtotal">
                            0 ₫
                        </span>
                    </div>

                    <!-- GIẢM GIÁ -->
                    <div class="summary-row">
                        <span>Giảm giá</span>

                        <span
                            id="payDiscount"
                            class="discount-value"
                        >
                            0 ₫
                        </span>
                    </div>

                    <!-- PHÍ VẬN CHUYỂN -->
                    <div class="summary-row">
                        <span>Phí vận chuyển</span>

                        <span id="payShipping">
                            30.000 ₫
                        </span>
                    </div>

                    <!-- TỔNG THANH TOÁN -->
                    <div class="summary-row total">
                        <span>Tổng thanh toán</span>

                        <strong id="payTotal">
                            0 ₫
                        </strong>
                    </div>

                </div>

                <!-- NÚT ĐẶT HÀNG -->
                <button
                    type="submit"
                    class="btn btn-primary btn-submit-order"
                    id="submitOrderBtn"
                >
                    <span id="submitButtonText">
                        Xác Nhận Đặt Hàng
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="secure-payment">
                    <i class="fa-solid fa-shield-halved"></i>

                    Thông tin thanh toán được bảo mật
                </div>

            </aside>

        </form>

    </div>
</main>

<!-- =====================================
     CỬA SỔ THANH TOÁN QR ACB
===================================== -->

<div class="payment-modal" id="qrPaymentModal">

    <div class="payment-modal-overlay"></div>

    <div class="payment-modal-content">

        <!-- ĐÓNG QR -->
        <button
            type="button"
            class="modal-close"
            id="closeQrModal"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- TIÊU ĐỀ QR -->
        <div class="qr-header">
            <div class="qr-success-icon">
                <i class="fa-solid fa-qrcode"></i>
            </div>

            <h2>Quét mã để thanh toán</h2>

            <p>
                MAISON MOCHA BAKERY
            </p>
        </div>

        <!-- HÌNH QR -->
        <div class="qr-code-container">
            <img
                id="paymentQrImage"
                src=""
                alt="Mã QR chuyển khoản ACB"
            >
        </div>

        <!-- SỐ TIỀN -->
        <div class="qr-payment-amount">
            <span>Số tiền thanh toán</span>

            <strong id="qrAmount">
                0 ₫
            </strong>
        </div>

        <!-- THÔNG TIN NGÂN HÀNG -->
        <div class="bank-transfer-info">

            <div>
                <span>Ngân hàng</span>
                <strong>ACB - Á Châu</strong>
            </div>

            <div>
                <span>Số tài khoản</span>
                <strong>39914597</strong>
            </div>

            <div>
                <span>Chủ tài khoản</span>
                <strong>TA THI MINH CHAU</strong>
            </div>

            <div>
                <span>Tên cửa hàng</span>
                <strong>MAISON MOCHA BAKERY</strong>
            </div>

            <div>
                <span>Nội dung chuyển khoản</span>

                <strong id="qrTransferContent">
                    --
                </strong>
            </div>

        </div>

        <!-- TRẠNG THÁI -->
        <div class="payment-waiting">
            <div>
                <strong>
                    Đang chờ thanh toán...
                </strong>

                <p>
                    Sau khi chuyển khoản, cửa hàng sẽ
                    kiểm tra giao dịch và xác nhận đơn hàng.
                </p>
            </div>
        </div>

        <!-- NÚT XỬ LÝ QR -->
        <div class="qr-action-buttons">

            <button
                type="button"
                class="btn btn-light qr-cancel-btn"
                id="cancelQrPayment"
            >
                Đóng
            </button>

        </div>

    </div>
</div>

@endsection

@section('scripts')

<!-- JAVASCRIPT THANH TOÁN -->
<script src="{{ asset('js/payment.js') }}?v=16"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const province = document.getElementById('orderProvince');
    const form = document.getElementById('paymentForm');
    const message = document.getElementById('deliveryRegionMessage');

    const regionButtons = document.querySelectorAll(
        '.delivery-region-option'
    );

    if (!province || !form) return;

    /* CHỌN KHU VỰC GIAO HÀNG */
    regionButtons.forEach(button => {

        button.addEventListener('click', () => {

            regionButtons.forEach(item => {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            province.value = button.dataset.region || '';

            province.dispatchEvent(
                new Event('change', { bubbles: true })
            );
        });
    });

    /* HIỂN THỊ THÔNG BÁO KHU VỰC */
    province.addEventListener('change', () => {

        if (!message) return;

        if (province.value === 'OTHER') {

            message.textContent =
                'Maison Mocha hiện chưa hỗ trợ giao hàng ngoài TP. Hồ Chí Minh.';

            message.style.color = '#b42318';

        } else if (province.value === 'HCM') {

            message.textContent =
                'Maison Mocha hỗ trợ giao bánh tại TP. Hồ Chí Minh.';

            message.style.color = '#8b6854';

        } else {

            message.textContent =
                'Vui lòng chọn khu vực giao hàng.';

            message.style.color = '#8b6854';
        }
    });

    /* KIỂM TRA TRƯỚC KHI TẠO ĐƠN */
    form.addEventListener('submit', event => {

        if (province.value !== 'HCM') {

            event.preventDefault();
            event.stopImmediatePropagation();

            alert(
                'Maison Mocha chỉ giao hàng trong TP. Hồ Chí Minh. Vui lòng chọn khu vực TP. Hồ Chí Minh.'
            );

            document.querySelector(
                '[data-region="HCM"]'
            )?.focus();

            return;
        }


    }, true);

});
</script>

@endsection
