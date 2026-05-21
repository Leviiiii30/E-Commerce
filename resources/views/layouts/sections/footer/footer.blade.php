@php
$containerFooter = !empty($containerNav) ? $containerNav : 'container-fluid';
@endphp

<style>
    /* === FOOTER PREMIUM STYLES === */
    .content-footer {
        background: #f8fafc;
        border-top: 1px solid rgba(148, 163, 184, 0.25);
        position: relative;
        overflow: visible;
        color: #334155;
    }

    .content-footer::before {
        display: none;
    }

    .footer-container {
        padding: 1.2rem 0 0.8rem 0;
        position: relative;
        z-index: 1;
        block-size: auto !important;
        min-block-size: auto !important;
    }

    @keyframes footerGradientShift {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(50%); }
    }
    
    .footer-content {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .footer-brand {
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.25rem;
        letter-spacing: 0.5px;
    }
    
    .footer-text {
        color: #475569 !important;
        font-weight: 500;
        line-height: 1.8;
        transition: color 0.3s ease;
        font-size: 0.95rem;
    }
    
    .footer-text:hover {
        color: var(--text-secondary);
    }
    
    .footer-link {
        color: #334155;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        display: inline-block;
        padding: 0.35rem 0;
    }
    
    .footer-link::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%);
        border-radius: 2px;
        transition: width 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .footer-link:hover {
        color: #2563eb;
        transform: translateX(4px);
    }
    
    .footer-link:hover::before {
        width: 100%;
    }
    
    .footer-divider {
        width: 1px;
        height: 24px;
        background: rgba(148, 163, 184, 0.3);
    }

    /* === PREMIUM GRID LAYOUT === */
    .footer-grid {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        width: 100%;
    }

    .footer-brand-section {
        min-width: 220px;
        max-width: 280px;
        padding: 0.75rem 0;
    }

    .footer-brand-section p {
        line-height: 1.65;
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 0.9rem;
    }

    .footer-links {
        display: grid;
        grid-template-columns: repeat(2, minmax(140px, 1fr));
        gap: 1rem;
        flex: 1 1 280px;
        min-width: 240px;
    }

    .footer-links > div {
        background: transparent;
        border: none;
        padding: 0;
        box-shadow: none;
    }

    .footer-social-section {
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
        min-width: 160px;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.6rem;
        transition: transform 0.2s ease;
    }

    .footer-links h6,
    .footer-contact h6,
    .footer-newsletter h6 {
        margin-bottom: 0.9rem;
        font-size: 0.92rem;
        color: #111827;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        position: relative;
        padding-bottom: 0.6rem;
    }

    .footer-links h6::after,
    .footer-contact h6::after,
    .footer-newsletter h6::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 3px;
        background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%);
        border-radius: 2px;
    }

    .footer-links a {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        color: #475569;
        text-decoration: none;
        font-weight: 600;
        padding: 0.15rem 0;
        transition: color 0.2s ease, transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .footer-links a:hover {
        color: inherit;
    }

    .footer-links a i {
        margin-right: 0.35rem;
        font-size: 0.85rem;
    }

    /* NOTE: footer link highlight styles were removed to keep all footer links consistent */

    /* === NEWSLETTER SECTION === */
    .footer-newsletter {
        min-width: 260px;
        max-width: 340px;
        padding: 1.5rem 0;
    }

    .footer-newsletter p {
        font-size: 0.9rem;
        line-height: 1.6;
        color: var(--text-muted);
    }

    .newsletter-input {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .newsletter-input input[type="email"] {
        flex: 1 1 auto;
        padding: 0.75rem 1.25rem;
        border-radius: 0.875rem;
        border: 2px solid rgba(148, 163, 184, 0.2);
        outline: none;
        background: rgba(255, 255, 255, 0.95);
        font-weight: 500;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .newsletter-input input[type="email"]:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        background: #fff;
    }

    .newsletter-input input[type="email"]::placeholder {
        color: rgba(148, 163, 184, 0.6);
    }

    .newsletter-input button {
        padding: 0.75rem 1.5rem;
        border-radius: 0.875rem;
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: #fff;
        border: none;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        font-size: 0.8rem;
    }

    .newsletter-input button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
    }

    .newsletter-input button:active {
        transform: translateY(0);
    }

    /* === SOCIAL LINKS === */
    .footer-social {
        margin-top: 1.25rem;
        display: flex;
        gap: 0.75rem;
    }

    .footer-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 0.875rem;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(6, 182, 212, 0.08) 100%);
        color: #2563eb;
        text-decoration: none;
        font-size: 1.3rem;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: 1px solid rgba(37, 99, 235, 0.15);
        cursor: pointer;
    }

    .footer-social a:hover {
        background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
        color: #fff;
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.25);
        border-color: transparent;
    }

    /* === FOOTER DIVIDER === */
    .footer-divider-premium {
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, rgba(37, 99, 235, 0.15) 50%, transparent 100%);
        margin: 1rem 0;
    }

    /* === FOOTER BOTTOM === */
    .footer-bottom {
        margin-top: 1rem;
        padding-top: 0.85rem;
        border-top: 1px solid rgba(148, 163, 184, 0.15);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        color: #64748b;
        font-size: 0.85rem;
    }

    .footer-bottom-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .footer-simple-text {
        color: #475569;
        font-size: 0.95rem;
        line-height: 1.8;
        padding: 1rem 0 0 0;
    }

    .footer-simple-text p {
        margin: 0;
    }

    .footer-bottom-right {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .payment-methods {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .payment-methods img {
        height: 24px;
        opacity: 0.85;
        transition: all 0.3s ease;
    }

    .payment-methods img:hover {
        opacity: 1;
        transform: scale(1.05);
    }

    /* === FOOTER BADGES === */
    .footer-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(6, 182, 212, 0.08) 100%);
        border: 1px solid rgba(37, 99, 235, 0.15);
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #2563eb;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .footer-badge i {
        font-size: 1rem;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .footer-container {
            padding: 2.5rem 0 1.5rem 0;
        }

        .footer-content {
            gap: 2rem;
        }

        .footer-grid {
            gap: 2rem;
        }

        .footer-links {
            gap: 2rem;
            grid-template-columns: 1fr;
            flex: 1 1 100%;
        }

        .footer-social-section {
            justify-content: flex-start;
        }

        .footer-newsletter {
            flex: 1 1 100%;
        }

        .footer-bottom {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.25rem;
        }

        .footer-bottom-right {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .footer-container {
            padding: 2rem 0 1rem 0;
        }

        .footer-content {
            gap: 1.5rem;
        }

        .footer-links {
            gap: 1.5rem;
            grid-template-columns: 1fr;
        }

        .footer-social-section {
            justify-content: flex-start;
        }

        .footer-brand-section {
            min-width: 100%;
        }

        .footer-newsletter {
            min-width: 100%;
        }

        .newsletter-input {
            flex-direction: column;
        }

        .newsletter-input input,
        .newsletter-input button {
            width: 100%;
        }
    }
</style>

<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="{{ $containerFooter }}">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-grid">
                    <!-- Brand Section -->
                    <div class="footer-brand-section">
                        <div class="footer-brand">
                            <i class="bx bxs-heart" style="color: #ef4444; font-size: 1.35rem;"></i>
                            <span>AF TWO SPORTS</span>
                        </div>
                        <p class="footer-text">Toko olahraga online terpercaya dengan koleksi lengkap perlengkapan dan aksesoris olahraga berkualitas premium untuk semua jenis olahraga.</p>
                        <div style="margin-top: 1rem;">
                            <span class="footer-badge">
                                <i class="bx bx-check-circle"></i>
                                Terpercaya Sejak 2024
                            </span>
                        </div>
                    </div>

                    <!-- Links Sections -->
                    <div class="footer-links">
                        <!-- Explore Section -->
                        <div>
                            <h6><i class="bx bx-compass" style="margin-right: 0.5rem;"></i>Jelajahi</h6>
                            <ul>
                                <li><a class="footer-link" href="{{ route('shop.index') }}"><i class="bx bx-chevron-right" style="font-size: 0.85rem; margin-right: 0.3rem;"></i>Toko</a></li>
                                <li><a class="footer-link" href="{{ route('about') }}"><i class="bx bx-chevron-right" style="font-size: 0.85rem; margin-right: 0.3rem;"></i>Tentang Kami</a></li>
                                <li><a class="footer-link" href="{{ route('blog') }}"><i class="bx bx-chevron-right" style="font-size: 0.85rem; margin-right: 0.3rem;"></i>Blog</a></li>
                                <li><a class="footer-link" href="{{ route('contact') }}"><i class="bx bx-chevron-right" style="font-size: 0.85rem; margin-right: 0.3rem;"></i>Kontak Kami</a></li>
                            </ul>
</div>

                    <!-- Social Section -->
                    <div class="footer-social-section">
                        <div class="footer-social">
                            <a href="https://www.facebook.com" aria-label="Facebook" title="Facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="https://www.instagram.com" aria-label="Instagram" title="Instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="https://twitter.com" aria-label="Twitter" title="Twitter"><i class="bx bxl-twitter"></i></a>
                            <a href="https://www.youtube.com" aria-label="YouTube" title="YouTube"><i class="bx bxl-youtube"></i></a>
                            <a href="https://www.tiktok.com" aria-label="TikTok" title="TikTok"><i class="bx bxl-tiktok"></i></a>
                            <a href="https://wa.me/6282180987229" aria-label="WhatsApp" title="WhatsApp"><i class="bx bxl-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Divider -->
            <div class="footer-divider-premium"></div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-left">
                    <span><i class="bx bx-copyright" style="font-size: 0.95rem; margin-right: 0.35rem;"></i><strong>2024-<script>document.write(new Date().getFullYear())</script></strong> AF TWO SPORTS</span>
                    <span style="color: var(--text-muted);">Semua hak dilindungi</span>
                </div>
                <div class="footer-bottom-right">
                </div>
            </div>
        </div>
    </div>
</footer>
<!--/ Footer-->