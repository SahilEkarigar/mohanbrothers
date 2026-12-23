<header class="site-header" id="siteHeader">
    <div class="nav-container">
        <!-- Logo (Left) -->
        <div class="nav-brand-col">
            <a href="<?= base_url() ?>" class="nav-brand" aria-label="Mohan Brothers — Ambros India">
                <img src="<?= base_url('assets/images/logo9.svg') ?>" alt="Mohan Brothers — Ambros India"
                    class="nav-logo-img" height="65" loading="eager" fetchpriority="high">
            </a>
        </div>

        <!-- Desktop Navigation Links (Center) -->
        <nav class="nav-links-center" aria-label="Main Navigation">
            <a href="<?= base_url('#products') ?>" class="nav-link-item">Products</a>
            <a href="<?= base_url('#labs') ?>" class="nav-link-item">Labs</a>
            <a href="<?= base_url('#about') ?>" class="nav-link-item">About</a>
            <a href="<?= base_url('#applications') ?>" class="nav-link-item">Applications</a>
            <a href="<?= base_url('#contact') ?>" class="nav-link-item">Resources</a>
            <a href="<?= base_url('#contact') ?>" class="nav-link-item">Contact</a>
        </nav>

        <!-- Right Controls -->
        <div class="nav-controls-col">
            <button type="button" class="nav-search-btn" id="navSearchBtn"
                aria-label="Search apparatus and laboratories" title="Search apparatus & labs (Ctrl+K)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </button>

            <button type="button" class="mobile-toggle" id="mobileToggle" aria-label="Open Navigation Menu"
                title="Open menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation Menu">
    <div class="mobile-menu-top">
        <a href="<?= base_url() ?>" class="mobile-menu-brand" aria-label="Mohan Brothers — Ambros India">
            <img src="<?= base_url('assets/images/logo.svg') ?>" alt="Mohan Brothers — Ambros India"
                class="mobile-menu-logo-img" width="214" height="46">
        </a>
        <button type="button" class="mobile-close-btn" id="mobileClose" aria-label="Close menu">&times;</button>
    </div>
    <nav class="mobile-menu-links" aria-label="Mobile Navigation">
        <a href="<?= base_url('#products') ?>" class="mobile-nav-link">Products</a>
        <a href="<?= base_url('#labs') ?>" class="mobile-nav-link">Labs</a>
        <a href="<?= base_url('#about') ?>" class="mobile-nav-link">About</a>
        <a href="<?= base_url('#applications') ?>" class="mobile-nav-link">Applications</a>
        <a href="<?= base_url('#contact') ?>" class="mobile-nav-link">Resources</a>
        <a href="<?= base_url('#contact') ?>" class="mobile-nav-link">Contact</a>
    </nav>
</div>