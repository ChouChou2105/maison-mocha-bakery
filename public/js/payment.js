
/* =====================================================
   MAISON MOCHA BAKERY - PAYMENT.JS
   COD + ACB VIETQR + VOUCHER + GIAO HÀNG TP.HCM
===================================================== */

let selectedCartItems = [];
let currentSubtotal = 0;
let shippingFee = 30000;
let currentOrder = null;
let appliedVoucher = null;
let currentDiscountAmount = 0;

const BANK_CONFIG = {
    bankCode: "970416",
    bankName: "ACB",
    accountNumber: "39914597",
    accountName: "TA THI MINH CHAU",
    storeName: "MAISON MOCHA BAKERY"
};

document.addEventListener("DOMContentLoaded", () => {
    if (typeof setupHeader === "function") {
        setupHeader("cart");
    }

    initPaymentPage();

    const form = document.getElementById("paymentForm");

    if (form) {
        form.addEventListener("submit", handleOrderSubmit);
    }
});

/* =====================================================
   INIT
===================================================== */

async function initPaymentPage() {
    const user = getCurrentUser();

    if (!user) {
        showToast(
            "Vui lòng đăng nhập trước khi thanh toán.",
            "error"
        );

        setTimeout(() => {
            window.location.href = "/login";
        }, 1200);

        return;
    }

    if (typeof loadCartFromBackend === "function") {
        try {
            await loadCartFromBackend();
        } catch (error) {
            console.warn("Không đồng bộ được giỏ hàng:", error);
        }
    }

    loadCustomerInformation(user);
    loadSelectedCartItems();
    setupPaymentMethods();
    setupCustomerEditing();
    setupModalEvents();
    setupVoucher();
    setupDeliveryRegion();
}

/* =====================================================
   THÔNG TIN KHÁCH HÀNG
===================================================== */

function loadCustomerInformation(user) {
    const name =
        user.HoTen ||
        user.hoTen ||
        user.fullName ||
        user.name ||
        "";

    const phone =
        user.SDT ||
        user.sdt ||
        user.phone ||
        user.phoneNumber ||
        "";

    const address =
        user.DiaChi ||
        user.diaChi ||
        user.address ||
        "";

    const nameInput = document.getElementById("orderFullName");
    const phoneInput = document.getElementById("orderPhone");
    const addressInput = document.getElementById("orderAddress");

    if (nameInput) nameInput.value = name;
    if (phoneInput) phoneInput.value = phone;
    if (addressInput) addressInput.value = address;

    updateCustomerInfoView();

    if (!name || !phone || !address) {
        openCustomerEditForm();
    }
}

function updateCustomerInfoView() {
    const fullName =
        document.getElementById("orderFullName")?.value.trim() || "";

    const phone =
        document.getElementById("orderPhone")?.value.trim() || "";

    const address =
        document.getElementById("orderAddress")?.value.trim() || "";

    const nameDisplay = document.getElementById("displayFullName");
    const phoneDisplay = document.getElementById("displayPhone");
    const addressDisplay = document.getElementById("displayAddress");

    if (nameDisplay) nameDisplay.textContent = fullName || "--";
    if (phoneDisplay) phoneDisplay.textContent = phone || "--";
    if (addressDisplay) addressDisplay.textContent = address || "--";
}

function setupCustomerEditing() {
    const editBtn = document.getElementById("editInfoBtn");
    const cancelBtn = document.getElementById("cancelEditBtn");
    const saveBtn = document.getElementById("saveInfoBtn");

    if (!editBtn || !cancelBtn || !saveBtn) return;

    editBtn.addEventListener("click", openCustomerEditForm);

    cancelBtn.addEventListener("click", () => {
        document.getElementById("customerInfoForm")
            ?.classList.add("hidden");

        document.getElementById("customerInfoView")
            ?.classList.remove("hidden");

        editBtn.classList.remove("hidden");
    });

    saveBtn.addEventListener("click", () => {
        const name =
            document.getElementById("orderFullName")?.value.trim() || "";

        const phone =
            document.getElementById("orderPhone")?.value.trim() || "";

        const address =
            document.getElementById("orderAddress")?.value.trim() || "";

        if (!name || !phone || !address) {
            showToast(
                "Vui lòng nhập đầy đủ thông tin nhận hàng.",
                "error"
            );
            return;
        }

        if (!isValidPhone(phone)) {
            showToast("Số điện thoại không hợp lệ.", "error");
            return;
        }

        updateCustomerInfoView();

        document.getElementById("customerInfoForm")
            ?.classList.add("hidden");

        document.getElementById("customerInfoView")
            ?.classList.remove("hidden");

        editBtn.classList.remove("hidden");

        showToast(
            "Đã cập nhật thông tin nhận hàng.",
            "success"
        );
    });
}

function openCustomerEditForm() {
    document.getElementById("customerInfoView")
        ?.classList.add("hidden");

    document.getElementById("customerInfoForm")
        ?.classList.remove("hidden");

    document.getElementById("editInfoBtn")
        ?.classList.add("hidden");
}

function isValidPhone(phone) {
    const normalized = phone.replace(/[\s-]/g, "");
    return /^(0|\+84)[0-9]{9,10}$/.test(normalized);
}

/* =====================================================
   KHU VỰC GIAO HÀNG TP.HCM
===================================================== */

function setupDeliveryRegion() {
    const provinceInput = document.getElementById("orderProvince");
    const message = document.getElementById("deliveryRegionMessage");

    if (!provinceInput) return;

    const buttons = document.querySelectorAll(
        ".delivery-region-option"
    );

    buttons.forEach(button => {
        button.addEventListener("click", () => {
            buttons.forEach(item => {
                item.classList.remove("active");
                item.setAttribute("aria-pressed", "false");
            });

            button.classList.add("active");
            button.setAttribute("aria-pressed", "true");

            provinceInput.value = button.dataset.region || "";

            provinceInput.dispatchEvent(
                new Event("change", { bubbles: true })
            );
        });
    });

    provinceInput.addEventListener("change", () => {
        if (!message) return;

        if (provinceInput.value === "OTHER") {
            message.textContent =
                "Maison Mocha chưa hỗ trợ giao hàng ngoài TP. Hồ Chí Minh.";

            message.style.color = "#b42318";
        } else {
            message.textContent =
                "Maison Mocha hiện chỉ giao bánh trong TP. Hồ Chí Minh.";

            message.style.color = "#8b6854";
        }
    });
}

/* =====================================================
   LOAD CART
===================================================== */

function loadSelectedCartItems() {
    const cart = getCart();

    selectedCartItems = cart.filter(
        item => item.Chon !== false
    );

    if (selectedCartItems.length === 0) {
        showToast(
            "Chưa có sản phẩm nào được chọn để thanh toán.",
            "error"
        );

        setTimeout(() => {
            window.location.href = "/cart";
        }, 1200);

        return;
    }

    renderPaymentSummary();
}

function getItemPrice(item) {
    return Number(
        item.DonGia ??
        item.Gia ??
        item.price ??
        0
    );
}

function getItemQuantity(item) {
    return Number(
        item.SoLuong ??
        item.quantity ??
        1
    );
}

/* =====================================================
   TÓM TẮT ĐƠN HÀNG
===================================================== */

function renderPaymentSummary() {
    const itemsList = document.getElementById("paymentItemsList");

    if (!itemsList) return;

    currentSubtotal = selectedCartItems.reduce(
        (sum, item) => {
            return sum + getItemPrice(item) * getItemQuantity(item);
        },
        0
    );

    const finalTotal = Math.max(
        0,
        currentSubtotal + shippingFee - currentDiscountAmount
    );

    itemsList.innerHTML = selectedCartItems.map(item => {
        const quantity = getItemQuantity(item);
        const total = getItemPrice(item) * quantity;

        const name = escapeHTML(
            item.TenSP ||
            item.TenSanPham ||
            item.name ||
            "Sản phẩm"
        );

        return `
            <div class="order-item-row">
                <div class="order-item-info">
                    <strong>${name}</strong>
                    <small>Số lượng: ${quantity}</small>
                </div>

                <strong class="order-item-price">
                    ${formatVND(total)}
                </strong>
            </div>
        `;
    }).join("");

    const count = document.getElementById("paymentItemCount");
    const subtotal = document.getElementById("paySubtotal");
    const discount = document.getElementById("payDiscount");
    const shipping = document.getElementById("payShipping");
    const total = document.getElementById("payTotal");

    if (count) {
        count.textContent = `${selectedCartItems.length} sản phẩm`;
    }

    if (subtotal) {
        subtotal.textContent = formatVND(currentSubtotal);
    }

    if (discount) {
        discount.textContent = currentDiscountAmount > 0
            ? `- ${formatVND(currentDiscountAmount)}`
            : "0 ₫";
    }

    if (shipping) {
        shipping.textContent = formatVND(shippingFee);
    }

    if (total) {
        total.textContent = formatVND(finalTotal);
    }
}

/* =====================================================
   VOUCHER
===================================================== */

function setupVoucher() {
    const applyBtn = document.getElementById("applyVoucherBtn");
    const input = document.getElementById("discountCodeInput");

    if (!applyBtn || !input) return;

    applyBtn.addEventListener("click", async () => {
        const code = input.value.trim().toUpperCase();

        if (!code) {
            showVoucherMessage(
                "Vui lòng nhập mã giảm giá.",
                "error"
            );
            return;
        }

        applyBtn.disabled = true;
        applyBtn.textContent = "Đang kiểm tra...";

        try {
            const result = await fetchApi("/vouchers/validate", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    code,
                    orderTotal: currentSubtotal
                })
            });

            const voucher = result?.data || result;

            if (!voucher || !(voucher.MaKM || voucher.GiaTri !== undefined)) {
                throw new Error(
                    result?.message || "Mã giảm giá không hợp lệ."
                );
            }

            let amount = 0;

            if (voucher.LoaiKM === "Phần trăm") {
                amount = Math.floor(
                    currentSubtotal * Number(voucher.GiaTri) / 100
                );
            } else {
                amount = Number(voucher.GiaTri) || 0;
            }

            amount = Math.max(
                0,
                Math.min(amount, currentSubtotal)
            );

            appliedVoucher = {
                MaKM: voucher.MaKM || code,
                TenKM: voucher.TenKM || "Ưu đãi",
                LoaiKM: voucher.LoaiKM || "Tiền",
                GiaTri: Number(voucher.GiaTri) || 0,
                DiscountAmount: amount
            };

            currentDiscountAmount = amount;

            const label = voucher.LoaiKM === "Phần trăm"
                ? `${voucher.GiaTri}%`
                : formatVND(voucher.GiaTri);

            showVoucherMessage(
                `Áp dụng thành công: ${voucher.TenKM || code} – Giảm ${label}`,
                "success"
            );

            renderPaymentSummary();

            applyBtn.textContent = "Đã áp dụng";

        } catch (error) {
            clearVoucher();

            showVoucherMessage(
                error.message || "Không thể kiểm tra mã giảm giá.",
                "error"
            );

            renderPaymentSummary();

            applyBtn.textContent = "Áp dụng";
        } finally {
            applyBtn.disabled = false;
        }
    });

    input.addEventListener("keydown", event => {
        if (event.key === "Enter") {
            event.preventDefault();
            applyBtn.click();
        }
    });

    input.addEventListener("input", () => {
        if (!input.value.trim() && appliedVoucher) {
            clearVoucher();
            showVoucherMessage("", "");
            applyBtn.textContent = "Áp dụng";
            renderPaymentSummary();
        }
    });

    loadAvailableVouchers();
}

async function loadAvailableVouchers() {
    const container = document.getElementById(
        "availableVouchersList"
    );

    if (!container) return;

    try {
        const result = await fetchApi("/vouchers/available");

        const list = result?.data ||
            (Array.isArray(result) ? result : []);

        if (!Array.isArray(list)) return;

        container.innerHTML = list.map(voucher => {
            const discountText =
                voucher.LoaiKM === "Phần trăm"
                    ? `Giảm ${voucher.GiaTri}%`
                    : `Giảm ${formatVND(voucher.GiaTri)}`;

            const minText = voucher.DonToiThieu > 0
                ? `từ ${formatVND(voucher.DonToiThieu)}`
                : "mọi đơn";

            const code = escapeHTML(voucher.MaKM || "");

            return `
                <button
                    type="button"
                    class="voucher-chip"
                    data-voucher-code="${code}"
                >
                    <i class="fa-solid fa-tag"></i>
                    <strong>${code}</strong>:
                    ${discountText} (${minText})
                </button>
            `;
        }).join("");

        container.querySelectorAll("[data-voucher-code]")
            .forEach(button => {
                button.addEventListener("click", () => {
                    applyVoucherCode(
                        button.dataset.voucherCode
                    );
                });
            });

    } catch (error) {
        console.warn("Không tải được voucher:", error);
    }
}

function applyVoucherCode(code) {
    const input = document.getElementById("discountCodeInput");
    const button = document.getElementById("applyVoucherBtn");

    if (input && button) {
        input.value = code;
        button.click();
    }
}

function showVoucherMessage(message, type) {
    const element = document.getElementById("voucherMessage");

    if (!element) return;

    element.textContent = message;
    element.className = "voucher-message";

    if (type) {
        element.classList.add(type);
    }

    element.classList.toggle("hidden", !message);
}

function clearVoucher() {
    appliedVoucher = null;
    currentDiscountAmount = 0;
}

/* =====================================================
   PHƯƠNG THỨC THANH TOÁN
===================================================== */

function setupPaymentMethods() {
    document.querySelectorAll(
        'input[name="paymentMethod"]'
    ).forEach(radio => {
        radio.addEventListener(
            "change",
            updatePaymentMethodUI
        );
    });

    updatePaymentMethodUI();
}

function updatePaymentMethodUI() {
    const selected = document.querySelector(
        'input[name="paymentMethod"]:checked'
    );

    document.querySelectorAll(".method-option")
        .forEach(option => option.classList.remove("active"));

    if (selected) {
        selected.closest(".method-option")
            ?.classList.add("active");
    }

    const buttonText = document.getElementById(
        "submitButtonText"
    );

    if (buttonText) {
        buttonText.textContent = selected?.value === "BANK"
            ? "Thanh Toán Bằng QR"
            : "Xác Nhận Đặt Hàng";
    }
}

/* =====================================================
   XÁC NHẬN ĐƠN HÀNG
===================================================== */

async function handleOrderSubmit(event) {
    event.preventDefault();

    const region =
        document.getElementById("orderProvince")?.value || "";

    if (region !== "HCM") {
        showToast(
            "Maison Mocha chỉ giao hàng trong TP. Hồ Chí Minh.",
            "error"
        );
        return;
    }

    const user = getCurrentUser();

    if (!user) {
        showToast(
            "Phiên đăng nhập đã hết. Vui lòng đăng nhập lại.",
            "error"
        );
        return;
    }

    const maKH =
        user.MaKH ||
        user.maKH ||
        user.id ||
        user._id ||
        user.email ||
        "";

    if (!maKH) {
        showToast(
            "Không xác định được mã khách hàng.",
            "error"
        );
        return;
    }

    const fullName =
        document.getElementById("orderFullName")?.value.trim() || "";

    const phone =
        document.getElementById("orderPhone")?.value.trim() || "";

    const address =
        document.getElementById("orderAddress")?.value.trim() || "";

    const notes =
        document.getElementById("orderNotes")?.value.trim() || "";

    if (!fullName || !phone || !address) {
        showToast(
            "Vui lòng nhập đầy đủ thông tin nhận hàng.",
            "error"
        );

        openCustomerEditForm();
        return;
    }

    if (!isValidPhone(phone)) {
        showToast("Số điện thoại không hợp lệ.", "error");
        return;
    }

    if (!selectedCartItems.length) {
        showToast(
            "Không có sản phẩm để tạo đơn hàng.",
            "error"
        );
        return;
    }

    const paymentMethod =
        document.querySelector(
            'input[name="paymentMethod"]:checked'
        )?.value || "COD";

    // Nếu đơn chuyển khoản đã tạo, mở lại QR cũ
    // Không tạo trùng đơn hàng.
    if (paymentMethod === "BANK" && currentOrder?.MaDH) {
        showQrPaymentModal(
            currentOrder,
            currentOrder.QRCode
        );
        return;
    }

    const maDH = generateOrderCode();
    const now = new Date().toISOString();

    const orderData = {
        MaDH: maDH,
        MaKH: maKH,

        HoTenNguoiNhan: fullName,
        SDTNguoiNhan: phone,
        DiaChiNhan: address,
        TinhThanh: "TP. Hồ Chí Minh",
        GhiChu: notes,

        SanPhams: selectedCartItems.map(item => ({
            ...item,

            MaSP:
                item.MaSP ||
                item.maSP ||
                item._id ||
                "",

            TenSP:
                item.TenSP ||
                item.TenSanPham ||
                item.name ||
                "Sản phẩm",

            SoLuong: getItemQuantity(item),
            DonGia: getItemPrice(item)
        })),

        TongTienHang: Number(currentSubtotal),
        GiamGia: Number(currentDiscountAmount),

        ...(appliedVoucher ? {
            MaKM: appliedVoucher.MaKM,
            TenKM: appliedVoucher.TenKM,
            LoaiKM: appliedVoucher.LoaiKM,
            GiaTriKM: appliedVoucher.GiaTri
        } : {}),

        PhiVanChuyen: Number(shippingFee),

        TongThanhToan: Number(
            Math.max(
                0,
                currentSubtotal +
                shippingFee -
                currentDiscountAmount
            )
        ),

        PhuongThucThanhToan: paymentMethod === "BANK"
            ? "Chuyển khoản ngân hàng"
            : "Thanh toán khi nhận hàng (COD)",

        TrangThaiThanhToan: paymentMethod === "BANK"
            ? "Chờ thanh toán"
            : "Chưa thanh toán",

        TrangThaiDonHang: paymentMethod === "BANK"
            ? "Chờ thanh toán"
            : "Chờ xác nhận",

        NgayDat: now,
        NgayCapNhat: now
    };

    const payload = {
        maKH: maKH,
        order: orderData
    };

    if (paymentMethod === "BANK") {
        await startBankPayment(orderData, payload);
    } else {
        await createCodOrder(orderData, payload);
    }
}

/* =====================================================
   TẠO ĐƠN COD
===================================================== */

async function createCodOrder(orderData, payload) {
    setSubmitLoading(true);

    try {
        const response = await fetchApi("/orders", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        if (!response || response.success === false) {
            throw new Error(
                response?.message || "Không thể tạo đơn hàng."
            );
        }

        saveOrderToHistory(orderData);
        removeSelectedCartItems();

        showToast("Đặt hàng thành công!", "success");

        setTimeout(() => {
            window.location.href = "/orders";
        }, 1200);

    } catch (error) {
        console.error("COD ERROR:", error);

        showToast(
            `Không thể tạo đơn hàng: ${error.message}`,
            "error"
        );
    } finally {
        setSubmitLoading(false);
    }
}

/* =====================================================
   CHUYỂN KHOẢN ACB - VIETQR
===================================================== */

async function startBankPayment(orderData, payload) {
    setSubmitLoading(true);

    try {
        // Tạo QR trước, tránh tạo đơn nếu số tiền lỗi.
        const qrUrl = generateDemoVietQR(orderData);

        // Tạo đơn trong MongoDB với trạng thái Chờ thanh toán.
        const response = await fetchApi("/orders", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        if (!response || response.success === false) {
            throw new Error(
                response?.message || "Không thể tạo đơn hàng."
            );
        }

        currentOrder = {
            ...orderData,
            PaymentId: null,
            QRCode: qrUrl
        };

        saveOrderToHistory(currentOrder);

        showQrPaymentModal(currentOrder, qrUrl);

    } catch (error) {
        console.error("BANK ERROR:", error);

        currentOrder = null;

        showToast(
            `Không thể tạo đơn chuyển khoản: ${error.message}`,
            "error"
        );
    } finally {
        setSubmitLoading(false);
    }
}

function generateDemoVietQR(orderData) {
    const amount = Math.round(
        Number(orderData.TongThanhToan)
    );

    if (!Number.isFinite(amount) || amount <= 0) {
        throw new Error("Số tiền chuyển khoản không hợp lệ.");
    }

    const description = `MM ${orderData.MaDH}`;

    const params = new URLSearchParams({
        amount: String(amount),
        addInfo: description,
        accountName: BANK_CONFIG.accountName
    });

    return (
        `https://img.vietqr.io/image/` +
        `${BANK_CONFIG.bankCode}-` +
        `${BANK_CONFIG.accountNumber}-compact2.png?` +
        params.toString()
    );
}

/* =====================================================
   HIỂN THỊ QR
===================================================== */

function showQrPaymentModal(orderData, qrUrl) {
    const modal = document.getElementById("qrPaymentModal");

    if (!modal) {
        showToast(
            "Không tìm thấy cửa sổ thanh toán QR.",
            "error"
        );
        return;
    }

    const qrImage = document.getElementById("paymentQrImage");
    const amount = document.getElementById("qrAmount");
    const content = document.getElementById("qrTransferContent");

    if (qrImage) {
        qrImage.src = qrUrl;

        qrImage.onerror = () => {
            qrImage.onerror = null;

            showToast(
                "Không tải được mã QR. Vui lòng kiểm tra kết nối mạng.",
                "error"
            );
        };
    }

    if (amount) {
        amount.textContent = formatVND(
            orderData.TongThanhToan
        );
    }

    if (content) {
        content.textContent = `MM ${orderData.MaDH}`;
    }

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
}

/* =====================================================
   SỰ KIỆN CỬA SỔ QR
===================================================== */

function setupModalEvents() {
    const closeBtn = document.getElementById("closeQrModal");
    const cancelBtn = document.getElementById("cancelQrPayment");
    const confirmBtn = document.getElementById("confirmQrPayment");
    const modal = document.getElementById("qrPaymentModal");

    closeBtn?.addEventListener(
        "click",
        closeQrPaymentModal
    );

    cancelBtn?.addEventListener(
        "click",
        closeQrPaymentModal
    );

    modal?.addEventListener("click", event => {
        if (event.target === modal) {
            closeQrPaymentModal();
        }
    });

    if (confirmBtn) {
        confirmBtn.addEventListener("click", () => {
            if (!currentOrder) {
                showToast(
                    "Không tìm thấy đơn hàng chuyển khoản.",
                    "error"
                );
                return;
            }

            // Chỉ tiếp nhận thông báo của khách.
            // KHÔNG đánh dấu đã thanh toán.
            currentOrder.TrangThaiThanhToan = "Chờ thanh toán";
            currentOrder.TrangThaiDonHang = "Chờ thanh toán";

            saveOrderToHistory(currentOrder);

            removeSelectedCartItems();

            closeQrPaymentModal();

            showToast(
                "Đã tiếp nhận thông báo chuyển khoản. Cửa hàng sẽ xác minh giao dịch.",
                "success"
            );

            setTimeout(() => {
                window.location.href = "/orders";
            }, 1200);
        });
    }
}

function closeQrPaymentModal() {
    const modal = document.getElementById("qrPaymentModal");

    modal?.classList.remove("show");

    document.body.style.overflow = "";
    setSubmitLoading(false);

    // Giữ currentOrder để có thể xem lại QR
    // mà không tạo thêm đơn trùng.
}

/* =====================================================
   XÓA SẢN PHẨM ĐÃ ĐẶT KHỎI GIỎ
===================================================== */

function removeSelectedCartItems() {
    try {
        const cart = getCart();

        const remainingCart = cart.filter(
            item => item.Chon === false
        );

        saveCart(remainingCart);

    } catch (error) {
        console.error("Lỗi cập nhật giỏ hàng:", error);
    }
}

/* =====================================================
   LƯU LỊCH SỬ ĐƠN HÀNG
===================================================== */

function saveOrderToHistory(order) {
    if (!order || !order.MaDH) return;

    const user = getCurrentUser();

    const maKH =
        order.MaKH ||
        user?.MaKH ||
        user?.maKH ||
        user?.id ||
        user?._id ||
        user?.email ||
        "KH_GUEST";

    const storageKey =
        `sweet_bakery_orders_${maKH}`;

    let orders = [];

    try {
        const stored = localStorage.getItem(storageKey);

        if (stored) {
            const parsed = JSON.parse(stored);

            if (Array.isArray(parsed)) {
                orders = parsed;
            }
        }
    } catch (error) {
        console.warn(
            "Không đọc được lịch sử đơn hàng:",
            error
        );
    }

    const index = orders.findIndex(
        item => String(item.MaDH) === String(order.MaDH)
    );

    if (index >= 0) {
        orders[index] = {
            ...orders[index],
            ...order
        };
    } else {
        orders.unshift(order);
    }

    localStorage.setItem(
        storageKey,
        JSON.stringify(orders)
    );
}

/* =====================================================
   TẠO MÃ ĐƠN
===================================================== */

function generateOrderCode() {
    const timestamp = Date.now().toString().slice(-8);

    const random = Math.floor(
        10 + Math.random() * 90
    );

    return `DH${timestamp}${random}`;
}

/* =====================================================
   TRẠNG THÁI NÚT XÁC NHẬN
===================================================== */

function setSubmitLoading(isLoading) {
    const button = document.getElementById("submitOrderBtn");

    if (!button) return;

    button.disabled = isLoading;

    if (isLoading) {
        button.innerHTML = `
            <span class="loading-spinner"></span>
            Đang xử lý...
        `;
    } else {
        button.innerHTML = `
            <span id="submitButtonText"></span>
            <i class="fa-solid fa-arrow-right"></i>
        `;

        updatePaymentMethodUI();
    }
}

/* =====================================================
   FORMAT VND
===================================================== */

function formatVND(value) {
    const number = Number(value) || 0;

    return number.toLocaleString("vi-VN") + " ₫";
}

/* =====================================================
   CHỐNG HTML INJECTION
===================================================== */

function escapeHTML(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
