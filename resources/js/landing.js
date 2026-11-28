import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import Alpine from 'alpinejs';

gsap.registerPlugin(ScrollTrigger);

Alpine.data('warungApp', () => ({
    navOpen: false,
    searchOpen: false,
    cartOpen: false,
    loginOpen: false,
    adminSidebarOpen: false,
    selectedTheme: document.documentElement.dataset.theme === 'day' ? 'day' : 'night',
    productQuantity: 1,
    themes: [
        { id: 'day', name: 'Siang', bg: '#f8f5ec', surface: '#fffefa', surfaceAlt: '#f0f3e9', text: '#1d2b21', muted: '#788176', border: '#e8e8dc', accent: '#2e7140', strong: '#8ccb35', soft: 'rgba(46,113,64,.13)', glow: 'rgba(140,203,53,.2)', onAccent: '#062b18', forest: '#062b18', forestLight: '#104d2c', green: '#2e7140', lime: '#8ccb35', cream: '#f8f5ec', white: '#ffffff', ink: '#1d2b21', header: 'rgba(6,43,24,.82)', footer: '#041f12' },
        { id: 'night', name: 'Malam', bg: '#0f1a14', surface: '#16231b', surfaceAlt: '#1d2e23', text: '#e6ebdf', muted: '#a3b09f', border: '#2c3f32', accent: '#9bc864', strong: '#a9d36f', soft: 'rgba(155,200,100,.13)', glow: 'rgba(169,211,111,.2)', onAccent: '#0c1d12', forest: '#e6ebdf', forestLight: '#2f6b43', green: '#8fc27a', lime: '#9bc864', cream: '#0f1a14', white: '#16231b', ink: '#e6ebdf', header: 'rgba(15,26,20,.88)', footer: '#0a130e' },
    ],
    cartItems: [],
    favorites: {},
    toastMessage: '',
    toastTimeout: null,

    init() {
        try {
            const savedTheme = window.localStorage.getItem('tn-theme');
            const initialTheme = savedTheme || document.documentElement.dataset.theme;
            if (this.themes.some((theme) => theme.id === initialTheme)) {
                this.setTheme(initialTheme, false);
            } else {
                console.error('Tema tersimpan tidak dikenal; tema awal dari preferensi sistem digunakan.');
                this.setTheme(this.selectedTheme, false);
            }
        } catch (error) {
            console.error('Tema tersimpan tidak dapat dibaca.', error);
            this.setTheme(this.selectedTheme, false);
        }

        if (document.body.dataset.layout === 'admin') return;

        try {
            const savedItems = JSON.parse(window.localStorage.getItem('wdp-cart') || '[]');
            if (!Array.isArray(savedItems)) {
                console.error('Keranjang tersimpan memiliki format yang tidak valid.');
                return;
            }

            this.cartItems = savedItems
                .filter((item) => item && typeof item.name === 'string' && Number.isFinite(item.price))
                .map((item) => ({
                    name: item.name,
                    price: item.price,
                    product_id: Number(item.product_id) || 0,
                    slug: item.slug || '',
                    quantity: Number.isInteger(item.quantity) && item.quantity > 0 ? item.quantity : 1,
                    seller_id: Number(item.seller_id) || 0,
                    seller_name: item.seller_name || 'UMKM Tanoh Nanggroe',
                    stock: Number(item.stock) || 0,
                }))
                .filter((item) => item.product_id > 0);

            fetch('/keranjang/simpan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ items: this.cartItems }),
            }).catch((error) => console.error('Keranjang session tidak dapat disinkronkan.', error));
        } catch (error) {
            console.error('Keranjang tersimpan tidak dapat dibaca.', error);
        }
    },

    get cartCount() {
        return this.cartItems.reduce((total, item) => total + item.quantity, 0);
    },

    get cartTotal() {
        return this.cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
    },

    get cartGroups() {
        const groups = {};
        this.cartItems.forEach((item) => {
            const sellerId = String(item.seller_id || 0);
            if (!groups[sellerId]) {
                groups[sellerId] = {
                    seller_id: Number(sellerId),
                    seller_name: item.seller_name || 'UMKM Tanoh Nanggroe',
                    items: [],
                };
            }
            groups[sellerId].items.push(item);
        });
        return Object.values(groups);
    },

    groupSubtotal(group) {
        return group.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    },

    formatPrice(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(value);
    },

    showToast(message) {
        this.toastMessage = message;
        window.clearTimeout(this.toastTimeout);
        this.toastTimeout = window.setTimeout(() => {
            this.toastMessage = '';
        }, 2400);
    },

    async copyOrderCode(code) {
        try {
            if (window.isSecureContext && navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(code);
            } else {
                const field = document.createElement('textarea');
                field.value = code;
                field.setAttribute('readonly', '');
                field.style.position = 'fixed';
                field.style.opacity = '0';
                document.body.appendChild(field);
                field.select();

                let copied = false;
                try {
                    copied = document.execCommand('copy');
                } finally {
                    field.remove();
                }

                if (!copied) {
                    throw new Error('Browser tidak mendukung penyalinan kode pesanan.');
                }
            }

            this.showToast('Kode pesanan berhasil disalin.');
        } catch (error) {
            console.error('Kode pesanan tidak dapat disalin.', error);
            this.showToast('Kode pesanan tidak dapat disalin. Silakan salin secara manual.');
        }
    },

    setTheme(themeId, persist = true) {
        const theme = this.themes.find((option) => option.id === themeId);
        if (!theme) {
            console.error(`Tema "${themeId}" tidak dikenal.`);
            return;
        }

        const root = document.documentElement;
        root.classList.add('theme-transition');
        root.dataset.theme = theme.id;
        const themeColor = document.querySelector('meta[name="theme-color"]');
        if (themeColor) {
            themeColor.content = theme.bg;
        } else {
            console.error('Meta theme-color tidak ditemukan.');
        }
        root.style.setProperty('--theme-accent', theme.accent);
        root.style.setProperty('--theme-accent-strong', theme.strong);
        root.style.setProperty('--theme-accent-soft', theme.soft);
        root.style.setProperty('--theme-accent-glow', theme.glow);
        root.style.setProperty('--theme-on-accent', theme.onAccent);
        root.style.setProperty('--theme-bg', theme.bg);
        root.style.setProperty('--theme-surface', theme.surface);
        root.style.setProperty('--theme-surface-alt', theme.surfaceAlt);
        root.style.setProperty('--theme-text', theme.text);
        root.style.setProperty('--theme-muted', theme.muted);
        root.style.setProperty('--theme-border', theme.border);
        root.style.setProperty('--theme-forest', theme.forest);
        root.style.setProperty('--theme-forest-light', theme.forestLight);
        root.style.setProperty('--theme-green', theme.green);
        root.style.setProperty('--theme-lime', theme.lime);
        root.style.setProperty('--theme-cream', theme.cream);
        root.style.setProperty('--theme-white', theme.white);
        root.style.setProperty('--theme-ink', theme.ink);
        root.style.setProperty('--theme-header', theme.header);
        root.style.setProperty('--theme-footer', theme.footer);
        this.selectedTheme = theme.id;
        window.setTimeout(() => root.classList.remove('theme-transition'), 300);

        if (persist) {
            try {
                window.localStorage.setItem('tn-theme', theme.id);
            } catch (error) {
                console.error('Tema tidak dapat disimpan di browser ini.', error);
                this.showToast('Tema berubah, tetapi tidak dapat disimpan di browser ini.');
            }
        }
    },

    toggleTheme() {
        this.setTheme(this.selectedTheme === 'night' ? 'day' : 'night');
    },

    addToCart(name, price, productId, slug, sellerId = 0, sellerName = 'UMKM Tanoh Nanggroe', stock = 0, quantity = 1, persist = true) {
        const quantityToAdd = Math.max(1, Math.floor(Number(quantity) || 1));
        const existingItem = this.cartItems.find((item) => item.product_id === productId);
        if (existingItem) {
            existingItem.quantity = Math.min(existingItem.quantity + quantityToAdd, existingItem.stock || existingItem.quantity + quantityToAdd);
        } else {
            this.cartItems.push({ name, price, product_id: productId, slug, quantity: stock > 0 ? Math.min(quantityToAdd, stock) : quantityToAdd, seller_id: sellerId, seller_name: sellerName, stock });
        }
        if (persist) this.persistCart();
        this.showToast(`${name} ditambahkan ke keranjang.`);
    },

    async buyNow(name, price, productId, slug, sellerId, sellerName, stock, quantity) {
        this.addToCart(name, price, productId, slug, sellerId, sellerName, stock, quantity, false);
        try {
            window.localStorage.setItem('wdp-cart', JSON.stringify(this.cartItems));
            const response = await this.syncCartToSession();
            if (!response.ok) {
                throw new Error(`Server menolak penyimpanan keranjang (${response.status}).`);
            }
            this.openVendorCheckout(sellerId);
        } catch (error) {
            console.error('Checkout langsung tidak dapat menyimpan keranjang.', error);
            this.showToast('Produk tidak dapat disiapkan untuk checkout. Coba lagi.');
        }
    },

    removeFromCart(index) {
        this.cartItems.splice(index, 1);
        this.persistCart();
    },

    changeQuantity(index, change) {
        const item = this.cartItems[index];
        if (!item) return;
        const nextQuantity = item.quantity + change;
        if (nextQuantity > item.stock && item.stock > 0) {
            this.showToast(`Stok ${item.name} tersisa ${item.stock}.`);
            return;
        }
        item.quantity = Math.max(1, nextQuantity);
        this.persistCart();
    },

    prepareCheckout(event) {
        const sellerId = Number(event.currentTarget.dataset.sellerId || 0);
        const validItems = this.cartItems.filter((item) =>
            Number(item.product_id) > 0 && (!sellerId || Number(item.seller_id) === sellerId)
        );
        if (validItems.length === 0) {
            event.preventDefault();
            this.showToast('Keranjang tidak memiliki produk yang valid.');
            return false;
        }

        const hiddenItems = event.currentTarget.querySelector('[name=\"items\"]');
        if (hiddenItems) {
            hiddenItems.value = JSON.stringify(validItems.map((item) => ({
                product_id: item.product_id,
                quantity: item.quantity,
            })));
        }
        return true;
    },

    openVendorCheckout(sellerId) {
        this.cartOpen = false;
        window.location.assign(`/checkout?seller_id=${sellerId}`);
    },

    clearCart() {
        this.cartItems = [];
        this.persistCart();
    },

    clearVendorCart(sellerId) {
        this.cartItems = this.cartItems.filter((item) => Number(item.seller_id) !== Number(sellerId));
        this.persistCart();
    },

    persistCart() {
        try {
            window.localStorage.setItem('wdp-cart', JSON.stringify(this.cartItems));
            this.syncCartToSession().catch((error) => console.error('Keranjang session tidak dapat disimpan.', error));
        } catch (error) {
            console.error('Keranjang tidak dapat disimpan.', error);
            this.showToast('Keranjang tidak dapat disimpan di browser ini.');
        }
    },

    syncCartToSession() {
        return fetch('/keranjang/simpan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({ items: this.cartItems }),
        });
    },

    toggleFavorite(slug) {
        this.favorites[slug] = !this.favorites[slug];
        this.showToast(this.favorites[slug] ? 'Produk disimpan ke favorit.' : 'Produk dihapus dari favorit.');
    },

    closePanels() {
        const restoreAdminFocus = this.adminSidebarOpen;
        this.cartOpen = false;
        this.navOpen = false;
        this.searchOpen = false;
        this.loginOpen = false;
        this.adminSidebarOpen = false;

        if (restoreAdminFocus && this.$refs.adminMenuButton) {
            this.$nextTick(() => this.$refs.adminMenuButton.focus());
        }
    },

    closeAdminSidebar(restoreFocus = false) {
        this.adminSidebarOpen = false;

        if (restoreFocus && this.$refs.adminMenuButton) {
            this.$nextTick(() => this.$refs.adminMenuButton.focus());
        }
    },

    closeLoginMenuOnFocusLeave(event) {
        if (!event.currentTarget.contains(event.relatedTarget)) {
            this.loginOpen = false;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isAdminLayout = document.body.dataset.layout === 'admin';
const loader = document.querySelector('#loader');
const header = document.querySelector('#site-header');
const minimumLoaderDuration = 1000;
const loaderStartedAt = performance.now();
let lenis;
let siteRevealed = false;
let revealTimeout;

if (!reducedMotion && !isAdminLayout) {
    lenis = new Lenis({ duration: 1, smoothWheel: true, anchors: { offset: -88 } });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

function revealSite() {
    if (!loader || siteRevealed) return;

    if (reducedMotion) {
        siteRevealed = true;
        window.clearTimeout(revealTimeout);
        loader.remove();
        return;
    }

    const remainingLoaderDuration = minimumLoaderDuration - (performance.now() - loaderStartedAt);
    if (remainingLoaderDuration > 0) {
        window.clearTimeout(revealTimeout);
        revealTimeout = window.setTimeout(revealSite, remainingLoaderDuration);
        return;
    }

    siteRevealed = true;
    window.clearTimeout(revealTimeout);

    gsap.timeline({ onComplete: () => loader.remove() })
        .fromTo('.loader-mark', { scale: 0.85, rotate: -4, opacity: 0 }, { scale: 1, rotate: 0, opacity: 1, duration: 0.25, ease: 'back.out(1.4)' })
        .to('.loader', { yPercent: -105, duration: 0.4, ease: 'power2.inOut' }, '+=0.1');
}

if (document.readyState === 'complete') {
    revealSite();
} else {
    window.addEventListener('load', revealSite, { once: true });
    revealTimeout = window.setTimeout(revealSite, minimumLoaderDuration);
}

if (!reducedMotion && !isAdminLayout) {
    gsap.utils.toArray('.reveal:not(.category-card):not(.benefit-card):not(.product-card):not(.merchant-card):not(.step-card):not(.review-placeholder)').forEach((element, index) => {
        const isCopy = element.closest('.hero-copy, .merchant-copy, .cta-copy, .section-heading');
        const isMedia = element.matches('img, .hero-art, .merchant-photo, .cta-art, .category-card');
        const isDown = element.classList.contains('fade-down');
        let fromVars = { y: 24, opacity: 0 };

        if (isDown) {
            fromVars = { y: -24, opacity: 0 };
        } else if (isMedia) {
            fromVars = { x: 35, scale: 0.96, opacity: 0 };
        } else if (isCopy) {
            fromVars = { x: -30, opacity: 0 };
        }

        gsap.fromTo(element, fromVars, {
            x: 0,
            y: 0,
            scale: 1,
            opacity: 1,
            duration: 0.72,
            delay: Math.min(index % 4, 3) * 0.05,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 92%',
                end: 'bottom 8%',
                toggleActions: 'play reverse play reverse',
            },
        });
    });

    const categoryCards = gsap.utils.toArray('.category-card');
    if (categoryCards.length) {
        categoryCards.forEach((card, index) => {
            gsap.from(card, {
                y: 28,
                opacity: 0,
                scale: 0.985,
                duration: 0.72,
                delay: index * 0.075,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    end: 'bottom 8%',
                    toggleActions: 'play reverse play reverse',
                },
            });

            const icon = card.querySelector('.category-icon');
            const copy = card.querySelector('.category-copy');

            if (icon) {
                gsap.from(icon, {
                    y: -6,
                    scale: 0.88,
                    opacity: 0,
                    duration: 0.48,
                    delay: 0.12 + (index * 0.075),
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 88%',
                        end: 'bottom 8%',
                        toggleActions: 'play reverse play reverse',
                    },
                });
            }

            if (copy) {
                gsap.from(copy, {
                    y: 10,
                    opacity: 0,
                    duration: 0.58,
                    delay: 0.18 + (index * 0.075),
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 88%',
                        end: 'bottom 8%',
                        toggleActions: 'play reverse play reverse',
                    },
                });
            }
        });
    }

    [
        ['.benefit-card', '.benefit-grid'],
        ['.product-card', '.product-grid'],
        ['.merchant-card', '.merchant-grid'],
        ['.step-card', '.steps-grid'],
        ['.review-placeholder', '.review-placeholder-grid'],
    ].forEach(([cardSelector, gridSelector]) => {
        const cards = gsap.utils.toArray(cardSelector);
        const grid = document.querySelector(gridSelector);
        if (!cards.length || !grid) return;

        gsap.fromTo(cards, {
            y: 30,
            scale: 0.97,
            opacity: 0,
        }, {
            y: 0,
            scale: 1,
            opacity: 1,
            duration: 0.78,
            stagger: 0.09,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: grid,
                start: 'top 88%',
                end: 'bottom 8%',
                toggleActions: 'play reverse play reverse',
            },
        });
    });

    gsap.fromTo('.site-header', { y: -18, opacity: 0 }, {
        y: 0,
        opacity: 1,
        duration: 0.72,
        ease: 'power3.out',
    });

    gsap.fromTo('.site-footer', { y: 24, opacity: 0.35 }, {
        y: 0,
        opacity: 1,
        duration: 0.85,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '.site-footer',
            start: 'top 92%',
            end: 'bottom 8%',
            toggleActions: 'play reverse play reverse',
        },
    });

    gsap.to('.hero-leaf-one, .cta-leaf-one', {
        y: -26,
        rotate: 8,
        scrollTrigger: { trigger: '.hero, .cta-section', start: 'top bottom', end: 'bottom top', scrub: 1.1 },
    });
    gsap.to('.hero-leaf-two, .cta-leaf-two', {
        y: 24,
        rotate: -8,
        scrollTrigger: { trigger: '.hero, .cta-section', start: 'top bottom', end: 'bottom top', scrub: 1.1 },
    });

    if (document.querySelector('#steps-line') && document.querySelector('.steps-grid')) {
        gsap.to('#steps-line', {
            width: '100%',
            scrollTrigger: { trigger: '.steps-grid', start: 'top 78%', end: 'bottom 60%', scrub: 0.7 },
        });
    }

    if (document.querySelector('.hero-produce-card')) {
        gsap.to('.hero-produce-card', {
            y: -14,
            rotate: -4,
            duration: 4.8,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
        });
    }
}

function updateHeader() {
    header?.classList.toggle('is-scrolled', window.scrollY > 24);
}

window.addEventListener('scroll', updateHeader, { passive: true });
updateHeader();

document.querySelectorAll('[data-scroll-top]').forEach((link) => {
    link.addEventListener('click', (event) => {
        event.preventDefault();

        if (lenis) {
            lenis.scrollTo(0, {
                offset: 0,
                duration: reducedMotion ? 0 : 1,
            });
        } else {
            window.scrollTo({
                top: 0,
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
        }

        window.history.replaceState(null, '', window.location.pathname);
    });
});

const searchInput = document.querySelector('#product-search');
const productCards = [...document.querySelectorAll('.product-card')];
const searchEmpty = document.querySelector('#search-empty');

searchInput?.addEventListener('input', (event) => {
    const query = event.target.value.trim().toLocaleLowerCase('id-ID');
    let visibleCount = 0;

    productCards.forEach((card) => {
        const searchableText = `${card.dataset.name} ${card.dataset.category}`.toLocaleLowerCase('id-ID');
        const matches = searchableText.includes(query);
        card.hidden = !matches;
        if (matches) visibleCount += 1;
    });

    if (searchEmpty) searchEmpty.hidden = query.length === 0 || visibleCount > 0;
});

searchInput?.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter') return;

    event.preventDefault();
    const productsUrl = new URL(searchInput.dataset.productsUrl, window.location.origin);
    productsUrl.searchParams.set('search', searchInput.value.trim());
    window.location.assign(productsUrl);
});

const productImageInput = document.querySelector('#product-image');
const productImagePreview = document.querySelector('#product-image-preview');
const productImagePreviewFrame = document.querySelector('#product-image-preview-frame');
let productImagePreviewUrl;

productImageInput?.addEventListener('change', () => {
    if (productImagePreviewUrl) URL.revokeObjectURL(productImagePreviewUrl);
    productImagePreviewUrl = undefined;

    const file = productImageInput.files?.[0];
    if (!file || !file.type.startsWith('image/')) {
        productImagePreviewFrame.hidden = true;
        productImagePreview.removeAttribute('src');
        return;
    }

    productImagePreviewUrl = URL.createObjectURL(file);
    productImagePreview.src = productImagePreviewUrl;
    productImagePreviewFrame.hidden = false;
});

window.addEventListener('pagehide', () => {
    if (productImagePreviewUrl) URL.revokeObjectURL(productImagePreviewUrl);
});
