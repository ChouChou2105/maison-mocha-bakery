
document.addEventListener("DOMContentLoaded", async () => {
    // Initialize Header Navigation
    setupHeader('home');

    // Year footer
    const yearEl = document.getElementById('year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    // 1. Load Featured Categories from API
    loadFeaturedCategories();

    // 2. Load Featured Products from API
    loadFeaturedProducts();

    // Newsletter Form
    const newsletterForm = document.getElementById("newsletterForm");
    if (newsletterForm) {
        newsletterForm.addEventListener("submit", event => {
            event.preventDefault();
            showToast("Cảm ơn bạn đã quan tâm Maison Mocha! ♥", "success");
            newsletterForm.reset();
        });
    }
});

const CATEGORY_ICONS = [
    'fa-solid fa-cake-candles',
    'fa-solid fa-bread-slice',
    'fa-solid fa-cookie-bite',
    'fa-solid fa-ice-cream',
    'fa-solid fa-mug-hot',
    'fa-solid fa-gift'
];

async function loadFeaturedCategories() {
    const container = document.getElementById('categoryContainer');
    if (!container) return;

    try {
        // Lấy danh mục và sản phẩm từ MongoDB thông qua API
        const [categoryRes, productRes] = await Promise.all([
            fetchApi('/categories'),
            fetchApi('/products')
        ]);

        const categories = Array.isArray(categoryRes)
            ? categoryRes
            : (categoryRes && Array.isArray(categoryRes.data)
                ? categoryRes.data
                : []);

        const products = Array.isArray(productRes)
            ? productRes
            : (productRes && Array.isArray(productRes.data)
                ? productRes.data
                : []);

        if (categories.length === 0) {
            console.warn('No categories returned from API');
            return;
        }

        // Chỉ lấy 6 danh mục đầu tiên
        const featuredCategories = categories.slice(0, 6);

        container.innerHTML = featuredCategories.map((cat, index) => {

            const icon = CATEGORY_ICONS[index];

            const maDM = cat.MaDM || cat._id || '';
            const tenDM = cat.TenDM || cat.name || 'Danh mục';

            // Đếm số sản phẩm thuộc danh mục này
            const count = products.filter(product => {
                const productMaDM =
                    product.MaDM ||
                    product.maDM ||
                    product.MaDanhMuc ||
                    product.maDanhMuc;

                return String(productMaDM) === String(maDM);
            }).length;

            return `
                <a class="category-card"
                   href="/menu?MaDM=${encodeURIComponent(maDM)}">

                    <div class="category-icon">
                        <i class="${icon}"></i>
                    </div>

                    <strong>${tenDM}</strong>

                    <small>${count} sản phẩm</small>

                </a>
            `;
        }).join('');

    } catch (error) {
        console.warn(
            'API error categories/products, using fallback',
            error
        );

        renderFallbackCategories(container);
    }
}

function renderFallbackCategories(container) {
    const fallbackCats = [
        { MaDM: 'DM01', TenDM: 'Bánh Kem Sinh Nhật', count: '12 loại' },
        { MaDM: 'DM02', TenDM: 'Bánh Mousse', count: '8 loại' },
        { MaDM: 'DM03', TenDM: 'Bánh Quy Thủ Công', count: '18 loại' },
        { MaDM: 'DM04', TenDM: 'Bánh Su Kem & Tart', count: '10 loại' },
        { MaDM: 'DM05', TenDM: 'Bánh Mì Ngọt', count: '6 sản phẩm' },
        { MaDM: 'DM06', TenDM: 'Trà & Cà Phê', count: '10 loại' }
    ];

    container.innerHTML = fallbackCats.map((cat, index) => `
        <a class="category-card" href="/menu?MaDM=${cat.MaDM}">
            <div class="category-icon">
                <i class="${CATEGORY_ICONS[index]}" aria-hidden="true"></i>
            </div>
            <strong>${cat.TenDM}</strong>
            <small>${cat.count}</small>
        </a>
    `).join('');
}

async function loadFeaturedProducts() {
    const container = document.getElementById('productContainer');
    if (!container) return;

    try {
        const res = await fetchApi('/products');

        const products = Array.isArray(res)
            ? res
            : (res && Array.isArray(res.data) ? res.data : []);

        if (!Array.isArray(products) || products.length === 0) {
            console.warn('No products returned from API');
            return;
        }

        const featuredList = products.slice(0, 8);

        container.innerHTML = featuredList
            .map((product, index) => renderProductCard(product, index))
            .join('');

        attachProductCardEvents();

    } catch (error) {
        console.warn(
            'API error products, using sample product items',
            error
        );
        renderFallbackProducts(container);
    }
}

function renderFallbackProducts(container) {
    const fallbackProducts = [
        {
            MaSP: 'BK01',
            TenSP: 'Bánh Kem Dâu',
            MoTa: 'Cốt bánh chiffon Nhật Bản tơi xốp, kem tươi whipping cream cùng dâu tây tươi mọng.',
            HinhAnh: [
                'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=800&q=80'
            ],
            KichThuoc: [
                { Ten: 'Nhỏ', Gia: 180000 }
            ],
            TrangThai: 'Đang bán'
        },
        {
            MaSP: 'BK02',
            TenSP: 'Tiramisu Cổ Điển',
            MoTa: 'Sự kết hợp hoàn hảo giữa cà phê espresso đậm đà, phô mai mascarpone béo ngậy.',
            HinhAnh: [
                'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=800&q=80'
            ],
            KichThuoc: [
                { Ten: 'Nhỏ', Gia: 165000 }
            ],
            TrangThai: 'Đang bán'
        },
        {
            MaSP: 'BK03',
            TenSP: 'Chiffon Matcha',
            MoTa: 'Bột trà xanh Matcha Uji Nhật Bản thượng hạng mang vị đắng nhẹ, mềm xốp.',
            HinhAnh: [
                'https://i0.wp.com/bakabee.com/wp-content/uploads/2025/03/matcha-chiffon-cake.jpg?fit=1024%2C1024&ssl=1'
            ],
            KichThuoc: [
                { Ten: 'Nhỏ', Gia: 150000 }
            ],
            TrangThai: 'Đang bán'
        },
        {
            MaSP: 'BK04',
            TenSP: 'Tart Trái Cây Tươi',
            MoTa: 'Đế tart bơ nướng giòn rụm, nhân kem custard béo nhẹ cùng việt quất và mâm xôi.',
            HinhAnh: [
                'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=800&q=80'
            ],
            KichThuoc: [
                { Ten: 'Nhỏ', Gia: 175000 }
            ],
            TrangThai: 'Đang bán'
        }
    ];

    container.innerHTML = fallbackProducts
        .map((p, idx) => renderProductCard(p, idx))
        .join('');

    attachProductCardEvents();
}

function renderProductCard(product, index = 0) {
    const maSP = product.MaSP || product._id || `BK0${index + 1}`;

    const tenSP = product.TenSP || 'Bánh ngọt Maison Mocha';

    const moTa = product.MoTa ||
        'Hương vị ngọt ngào chế tác thủ công mỗi sáng.';

    const imgUrl = resolveImageUrl(product.HinhAnh, index);

    let price = 0;

    if (
        Array.isArray(product.KichThuoc) &&
        product.KichThuoc.length > 0
    ) {
        price = product.KichThuoc[0].Gia || 0;
    } else if (product.Gia) {
        price = product.Gia;
    }

    const liked = isLiked(maSP);

    const tag = product.TrangThai ||
        (index === 0
            ? 'Bán chạy nhất'
            : index === 1
                ? 'Mới ra mắt'
                : 'Yêu thích');

    return `
        <article class="product-card" data-masp="${maSP}">
            <div class="product-image-wrap"
                 onclick="window.location.href='/details?MaSP=${maSP}'"
                 style="cursor:pointer;">

                <img src="${imgUrl}"
                     alt="${tenSP}"
                     onerror="this.src='${DEFAULT_CAKE_IMAGES[index % DEFAULT_CAKE_IMAGES.length]}'">

                <span class="product-tag">${tag}</span>

                <button class="btn-like-heart ${liked ? 'liked' : ''}"
                        data-masp="${maSP}"
                        title="Lưu yêu thích">
                    ${liked ? '♥' : '♡'}
                </button>
            </div>

            <div class="product-content">
                <h3 class="product-title"
                    onclick="window.location.href='/details?MaSP=${maSP}'"
                    style="cursor:pointer;">
                    ${tenSP}
                </h3>

                <div class="product-footer">
                    <span class="product-price">
                        ${formatVND(price)}
                    </span>

                    <button class="btn-add-cart"
                            data-masp="${maSP}"
                            title="Thêm vào giỏ hàng">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </button>
                </div>
            </div>
        </article>
    `;
}

function attachProductCardEvents() {
    setupFeaturedProductMotion();

    document.querySelectorAll('.btn-like-heart').forEach(btn => {
        btn.onclick = (e) => {
            e.stopPropagation();

            const maSP = btn.dataset.masp;
            const nowLiked = toggleLike(maSP);

            if (nowLiked) {
                btn.classList.add('liked');
                btn.textContent = '♥';
            } else {
                btn.classList.remove('liked');
                btn.textContent = '♡';
            }
        };
    });

    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.onclick = async (e) => {
            e.stopPropagation();

            const maSP = btn.dataset.masp;

            try {
                const product = await fetchApi(`/products/${maSP}`);
                addToCart(product);

            } catch (err) {
                const card = btn.closest('.product-card');
                const title = card.querySelector('.product-title').textContent;
                const priceText = card.querySelector('.product-price').textContent;

                const rawPrice =
                    parseInt(priceText.replace(/\D/g, '')) || 100000;

                const img = card.querySelector('img').src;

                addToCart({
                    MaSP: maSP,
                    TenSP: title,
                    HinhAnh: [img],
                    KichThuoc: [
                        { Ten: 'Nhỏ', Gia: rawPrice }
                    ]
                });
            }
        };
    });
}

// Animate only when a card enters view
function setupFeaturedProductMotion() {
    const container = document.getElementById('productContainer');

    if (
        !container ||
        !('IntersectionObserver' in window) ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) return;

    const cards = Array.from(
        container.querySelectorAll('.product-card')
    );

    const observer = new IntersectionObserver(entries => {
        const entering = entries.filter(entry => entry.isIntersecting);

        entering.forEach((entry, index) => {
            observer.unobserve(entry.target);

            if (
                typeof entry.target.animate !== 'function' ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ) return;

            const animation = entry.target.animate([
                { opacity: 0, translate: '0 22px' },
                { opacity: 1, translate: '0 0' }
            ], {
                duration: 620,
                delay: (index % 4) * 70,
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                fill: 'backwards'
            });

            entry.target.addEventListener(
                'focusin',
                () => animation.cancel(),
                { once: true }
            );

            const preference =
                window.matchMedia('(prefers-reduced-motion: reduce)');

            const stopMotion = () => {
                if (preference.matches) animation.cancel();
            };

            preference.addEventListener('change', stopMotion);

            animation.finished.catch(() => {}).finally(() => {
                preference.removeEventListener('change', stopMotion);
            });
        });
    }, { threshold: 0.08 });

    cards.forEach(card => observer.observe(card));
}
