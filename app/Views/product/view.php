<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main class="product-detail-page">

    <!-- 1. Breadcrumbs Ribbon -->
    <div class="prod-breadcrumb-bar">
        <div class="container-custom">
            <nav class="prod-breadcrumbs" aria-label="Breadcrumb">
                <a href="<?= base_url() ?>" class="prod-crumb-item prod-crumb-home">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        style="vertical-align: -1px; margin-right: 4px;">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Home
                </a>
                <span class="prod-crumb-sep">&rsaquo;</span>
                <?php if (!empty($product['category_slug'])): ?>
                    <a href="<?= base_url('category/' . esc($product['category_slug'])) ?>"
                        class="prod-crumb-item prod-crumb-cat">
                        <?= strtoupper(esc($product['category_name'] ?? 'LABORATORY')) ?>
                    </a>
                    <span class="prod-crumb-sep">&rsaquo;</span>
                <?php endif; ?>
                <span class="prod-crumb-item prod-crumb-current" aria-current="page">
                    <?= esc($product['name']) ?>
                </span>
            </nav>
        </div>
    </div>


    <!-- 2. Main Product Showcase Section -->
    <section class="prod-showcase-section">
        <div class="container-custom">

            <!-- Page Main Title -->
            <div class="prod-header-wrap fade-up">
                <div class="prod-header-meta">
                    <span class="prod-code-badge">CODE: <?= esc($product['code'] ?? '1100') ?></span>
                    <?php if (!empty($product['badge'])): ?>
                        <span class="prod-cert-badge"><?= esc($product['badge']) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="prod-main-title"><?= strtoupper(esc($product['name'])) ?></h1>
            </div>

            <!-- Two-Column Hero Showcase Grid -->
            <div class="prod-main-grid">

                <!-- Left Column: Image Showcase & Action Buttons -->
                <div class="prod-left-col fade-up">
                    <div class="prod-image-card">
                        <div class="prod-image-frame prod-image-frame-studio">
                            <img id="mainProductImage"
                                src="<?= (strpos($product['img'], 'http') === 0) ? esc($product['img']) : base_url(esc($product['img'])) ?>"
                                alt="<?= esc($product['name']) ?>" class="prod-hero-img prod-hero-img-contain">
                            <div class="prod-image-overlay-badge">AMBROS PRECISION</div>
                        </div>

                        <?php if (!empty($product['gallery']) && count($product['gallery']) > 1): ?>
                            <div class="prod-gallery-thumbs" role="list" aria-label="Product gallery">
                                <?php foreach ($product['gallery'] as $gIdx => $gItem):
                                    $gSrc = (strpos($gItem['src'], 'http') === 0) ? esc($gItem['src']) : base_url(esc($gItem['src']));
                                    ?>
                                    <button type="button"
                                        class="prod-gallery-thumb<?= $gIdx === 0 ? ' active' : '' ?>"
                                        data-img-src="<?= $gSrc ?>"
                                        data-img-alt="<?= esc($gItem['alt'] ?? $product['name']) ?>"
                                        aria-label="View image <?= $gIdx + 1 ?>: <?= esc($gItem['alt'] ?? $product['name']) ?>">
                                        <img src="<?= $gSrc ?>" alt="<?= esc($gItem['alt'] ?? $product['name']) ?>" loading="lazy">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Image Sub-badges -->
                        <?php
                        $highlights = $product['highlights'] ?? [
                            'Variable Speed Control',
                            '4 Adjustable Masses',
                            'Stainless Steel Shaft',
                        ];
                        ?>
                        <div class="prod-features-pills">
                            <?php foreach ($highlights as $hl): ?>
                                <span class="prod-feature-pill">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <?= esc($hl) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if (!empty($product['customizations'])): ?>
                        <?php $customizations = $product['customizations']; ?>
                        <div class="prod-variations-card prod-customize-card" id="prodCustomizeCard">
                            <div class="prod-variations-header">
                                <div>
                                    <span class="prod-variations-eyebrow">CUSTOMIZE PRODUCT</span>
                                    <h3 class="prod-variations-title">Add Custom Features</h3>
                                </div>
                                <div class="prod-customize-header-right">
                                    <button type="button" class="prod-customize-clear" id="clearCustomizationsBtn" style="display: none;">Clear all</button>
                                    <span class="prod-variations-count is-standard" id="customStatusBadge">Standard</span>
                                </div>
                            </div>

                            <p class="prod-customize-helper">
                                Optional — select one or more features below to request a customized product configuration with your enquiry.
                            </p>

                            <div class="prod-customize-list">
                                <?php foreach ($customizations as $opt):
                                    $optImg = !empty($opt['img'])
                                        ? ((strpos($opt['img'], 'http') === 0) ? $opt['img'] : base_url($opt['img']))
                                        : '';
                                    $optImgAlt = $opt['img_alt'] ?? $opt['title'];
                                    ?>
                                    <label class="prod-customize-item" data-custom-id="<?= esc($opt['id']) ?>">
                                        <span class="prod-variation-check-wrap">
                                            <input type="checkbox"
                                                class="custom-feature-checkbox"
                                                value="<?= esc($opt['title']) ?>"
                                                data-custom-id="<?= esc($opt['id']) ?>"
                                                data-feature-tag="<?= esc($opt['tag'] ?? '') ?>"
                                                <?php $optDetail = trim((string) ($opt['detail'] ?? $opt['desc'] ?? '')); ?>
                                                <?php if ($optDetail !== ''): ?>
                                                    data-feature-desc="<?= esc($optDetail) ?>"
                                                <?php endif; ?>
                                                <?php if ($optImg !== ''): ?>
                                                    data-feature-img="<?= esc($optImg) ?>"
                                                    data-feature-img-alt="<?= esc($optImgAlt) ?>"
                                                <?php endif; ?>>
                                            <span class="variation-custom-box" aria-hidden="true"></span>
                                        </span>

                                        <span class="prod-customize-content">
                                            <span class="prod-customize-row-top">
                                                <span class="prod-variation-name"><?= esc($opt['title']) ?></span>
                                                <?php if (!empty($opt['tag'])): ?>
                                                    <span class="prod-customize-tag"><?= esc($opt['tag']) ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <?php if (!empty($opt['desc'])): ?>
                                                <span class="prod-variation-summary"><?= esc($opt['desc']) ?></span>
                                            <?php endif; ?>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Quick Direct Action CTA Buttons -->
                    <div class="prod-cta-actions">
                        <a href="#quick-enquiry-form" class="btn-prod-quote" id="prodQuoteBtn"
                            onclick="document.getElementById('enquiryMsg').focus();">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" style="margin-right: 8px;">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                </path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <span id="prodQuoteBtnText">REQUEST QUOTATION</span>
                        </a>

                        <a id="prodWhatsappBtn"
                            href="https://api.whatsapp.com/send?phone=919810000000&text=Hello%20Mohan%20Brothers,%20I%20am%20interested%20in%20<?= urlencode($product['name']) ?>%20(Code:%20<?= esc($product['code']) ?>)."
                            target="_blank" rel="noopener noreferrer" class="btn-prod-whatsapp">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                                style="margin-right: 8px;">
                                <path
                                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.588 1.961.916 2.801.916 3.177 0 5.766-2.587 5.767-5.766 0-3.18-2.589-5.767-5.772-5.767zm0 10.428c-.808 0-1.632-.245-2.316-.677l-.166-.105-1.571.412.419-1.533-.111-.176c-.475-.757-.732-1.583-.732-2.453 0-2.463 2.004-4.467 4.468-4.467 2.468 0 4.47 2.004 4.47 4.468 0 2.464-2.005 4.468-4.468 4.468z" />
                            </svg>
                            WHATSAPP ENQUIRY
                        </a>

                        <?php if (!empty($product['brochure'])): ?>
                            <a href="<?= base_url('product/' . esc($product['slug']) . '/brochure') ?>"
                                class="btn-prod-brochure" download>
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                    style="margin-right: 8px;">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                DOWNLOAD BROCHURE (PDF)
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right Column: Descriptions, Experiments, Utilities & Specs -->
                <div class="prod-right-col fade-up" data-delay="100">

                    <div id="prodDetailsContainer" class="prod-details-stack">
                    <!-- Overview Description -->
                    <div class="prod-detail-block prod-overview-block">
                        <h3 class="prod-block-title">OVERVIEW</h3>
                        <div class="prod-overview-paragraphs">
                            <?php foreach (preg_split('/\r?\n\s*\r?\n/', trim($product['overview'])) as $para): ?>
                                <?php if (trim($para) !== ''): ?>
                                    <p class="prod-overview-text"><?= esc(trim($para)) ?></p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Selected Custom Feature Descriptions (shown dynamically when selected) -->
                    <div class="prod-detail-block prod-selected-features-block" id="selectedFeaturesBlock" style="display: none;">
                        <h3 class="prod-block-title">
                            SELECTED CUSTOM FEATURES
                            <span class="prod-selected-features-count" id="selectedFeaturesDescCount"></span>
                        </h3>
                        <div class="prod-selected-features-list" id="selectedFeaturesDescList"></div>
                    </div>

                    <!-- Key Principles Section -->
                    <?php if (!empty($product['key_principles'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">KEY PRINCIPLES</h3>
                            <div class="prod-kv-list">
                                <?php foreach ($product['key_principles'] as $pKey => $pVal): ?>
                                    <div class="prod-kv-row">
                                        <span class="prod-kv-dot" aria-hidden="true"></span>
                                        <div class="prod-kv-body">
                                            <strong class="prod-kv-title"><?= esc($pKey) ?></strong>
                                            <span class="prod-kv-desc"><?= esc($pVal) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Experiments Section -->
                    <?php if (!empty($product['experiments'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">EXPERIMENTS COVERED</h3>
                            <ol class="prod-exp-list">
                                <?php foreach ($product['experiments'] as $expIdx => $exp): ?>
                                    <li>
                                        <span class="prod-exp-badge"><?= sprintf('%02d', $expIdx + 1) ?></span>
                                        <span class="exp-text"><?= esc($exp) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    <?php endif; ?>

                    <!-- Panel Consists Section -->
                    <?php if (!empty($product['panel_consists'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">PANEL CONSISTS</h3>
                            <div class="prod-kv-list">
                                <?php foreach ($product['panel_consists'] as $pnKey => $pnVal): ?>
                                    <div class="prod-kv-row">
                                        <span class="prod-kv-dot" aria-hidden="true"></span>
                                        <div class="prod-kv-body">
                                            <strong class="prod-kv-title"><?= esc($pnKey) ?></strong>
                                            <span class="prod-kv-desc"><?= esc($pnVal) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Key Features Section -->
                    <?php if (!empty($product['features'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">KEY FEATURES</h3>
                            <ul class="prod-check-list">
                                <?php foreach ($product['features'] as $feat): ?>
                                    <li>
                                        <span class="prod-check-icon" aria-hidden="true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </span>
                                        <span class="exp-text"><?= esc($feat) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Variable Parameters Section -->
                    <?php if (!empty($product['variable_parameters'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">VARIABLE PARAMETERS</h3>
                            <div class="prod-kv-list">
                                <?php foreach ($product['variable_parameters'] as $vpKey => $vpVal): ?>
                                    <div class="prod-kv-row">
                                        <span class="prod-kv-dot" aria-hidden="true"></span>
                                        <div class="prod-kv-body">
                                            <strong class="prod-kv-title"><?= esc($vpKey) ?></strong>
                                            <span class="prod-kv-desc"><?= esc($vpVal) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Technical Specifications Table -->
                    <?php if (!empty($product['specifications'])): ?>
                        <div class="prod-detail-block prod-specs-block">
                            <h3 class="prod-block-title">TECHNICAL SPECIFICATIONS</h3>
                            <div class="prod-specs-table-wrap">
                                <table class="prod-specs-table">
                                    <tbody>
                                        <?php foreach ($product['specifications'] as $sKey => $sVal): ?>
                                            <tr>
                                                <th scope="row"><?= esc($sKey) ?></th>
                                                <td><?= esc($sVal) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Utilities Required Section -->
                    <?php if (!empty($product['utilities'])): ?>
                        <div class="prod-detail-block">
                            <h3 class="prod-block-title">UTILITIES REQUIRED</h3>
                            <div class="prod-kv-list">
                                <?php foreach ($product['utilities'] as $uKey => $uVal): ?>
                                    <div class="prod-kv-row">
                                        <span class="prod-kv-dot" aria-hidden="true"></span>
                                        <div class="prod-kv-body">
                                            <strong class="prod-kv-title"><?= esc($uKey) ?></strong>
                                            <span class="prod-kv-desc"><?= esc($uVal) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Disclaimer Section -->
                    <?php if (!empty($product['disclaimer'])): ?>
                        <div class="prod-disclaimer-box">
                            <h4 class="prod-disclaimer-title">Disclaimer</h4>
                            <ul>
                                <?php foreach ($product['disclaimer'] as $disc): ?>
                                    <li><?= esc($disc) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    </div><!-- /#prodDetailsContainer -->

                    <!-- Social Share Strip -->
                    <div class="prod-share-strip">
                        <span class="share-label">Share Product:</span>
                        <div class="share-buttons-row">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>"
                                target="_blank" rel="noopener noreferrer" class="social-share-btn fb"
                                title="Share on Facebook">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($product['name']) ?>"
                                target="_blank" rel="noopener noreferrer" class="social-share-btn tw"
                                title="Share on Twitter">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z" />
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()) ?>"
                                target="_blank" rel="noopener noreferrer" class="social-share-btn in"
                                title="Share on LinkedIn">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2zM4 6a2 2 0 11-2-2 2 2 0 012 2z" />
                                </svg>
                            </a>
                            <a href="https://pinterest.com/pin/create/button/?url=<?= urlencode(current_url()) ?>&media=<?= urlencode(base_url($product['img'])) ?>&description=<?= urlencode($product['name']) ?>"
                                target="_blank" rel="noopener noreferrer" class="social-share-btn pin"
                                title="Pin on Pinterest">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z" />
                                </svg>
                            </a>
                            <a href="https://api.whatsapp.com/send?text=Check%20out%20<?= urlencode($product['name']) ?>:%20<?= urlencode(current_url()) ?>"
                                target="_blank" rel="noopener noreferrer" class="social-share-btn wa"
                                title="Share via WhatsApp">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.588 1.961.916 2.801.916 3.177 0 5.766-2.587 5.767-5.766 0-3.18-2.589-5.767-5.772-5.767zm0 10.428c-.808 0-1.632-.245-2.316-.677l-.166-.105-1.571.412.419-1.533-.111-.176c-.475-.757-.732-1.583-.732-2.453 0-2.463 2.004-4.467 4.468-4.467 2.468 0 4.47 2.004 4.47 4.468 0 2.464-2.005 4.468-4.468 4.468z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 3. QUICK ENQUIRY FORM Section (Matching Reference Page) -->
    <section class="prod-enquiry-section" id="quick-enquiry-form">
        <div class="container-custom">

            <div class="prod-enquiry-card fade-up">

                <div class="prod-enquiry-header">
                    <span class="section-tag">GET AN OFFICIAL QUOTE</span>
                    <h2 class="prod-enquiry-title">QUICK ENQUIRY FORM</h2>
                    <p class="prod-enquiry-subtitle">Direct institutional quotation, specifications &amp; lab planning
                        for <strong><?= esc($product['name']) ?></strong></p>
                </div>

                <form id="productQuickEnquiryForm" class="prod-enquiry-form" method="POST"
                    action="<?= base_url('enquiry') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_name" value="<?= esc($product['name']) ?>">
                    <input type="hidden" name="product_code" value="<?= esc($product['code'] ?? '1100(A)') ?>">
                    <input type="hidden" id="productConfigInput" name="product_config" value="Standard">
                    <input type="hidden" id="selectedVariationsInput" name="selected_variations" value="">

                    <?php if (!empty($product['customizations'])): ?>
                        <div class="prod-enquiry-variations-bar" id="enquiryVariationsBar">
                            <span class="prod-enq-var-label">
                                Configuration:
                                <strong class="prod-enq-config-pill is-standard" id="enquiryConfigPill">Standard Product</strong>
                            </span>
                            <div class="prod-enq-var-chips" id="enquiryVariationChips"></div>
                        </div>
                    <?php endif; ?>

                    <div class="prod-form-grid">

                        <!-- Left Inputs Column -->
                        <div class="prod-form-left-col">
                            <div class="prod-form-group">
                                <label for="enquiryFullName" class="sr-only">Full Name</label>
                                <input type="text" id="enquiryFullName" name="name" class="prod-input-control"
                                    placeholder="Full Name *" required>
                            </div>

                            <div class="prod-form-group">
                                <label for="enquiryContact" class="sr-only">Contact Number</label>
                                <input type="tel" id="enquiryContact" name="phone" class="prod-input-control"
                                    placeholder="Contact Number *" required>
                            </div>

                            <div class="prod-form-group">
                                <label for="enquiryEmail" class="sr-only">e-mail ID</label>
                                <input type="email" id="enquiryEmail" name="email" class="prod-input-control"
                                    placeholder="e-mail ID *" required>
                            </div>

                            <div class="prod-form-group">
                                <label for="enquiryUserType" class="sr-only">I Am A</label>
                                <select id="enquiryUserType" name="user_type" class="prod-input-control" required style="background: #1e1e1e; color: #FFF;">
                                    <option value="" disabled selected>I am a: Institute / Vendor / Tender *</option>
                                    <option value="Institute">Institute (University / College)</option>
                                    <option value="Vendor">Vendor (Dealer / Reseller)</option>
                                    <option value="Tender">Tender (Govt / Turnkey Procurement)</option>
                                </select>
                            </div>

                            <div class="prod-form-group">
                                <label for="enquiryCountry" class="sr-only">Country</label>
                                <input type="text" id="enquiryCountry" name="country" class="prod-input-control"
                                    placeholder="Country" value="India">
                            </div>

                            <div class="prod-form-group">
                                <label for="enquiryCity" class="sr-only">City</label>
                                <input type="text" id="enquiryCity" name="city" class="prod-input-control"
                                    placeholder="City">
                            </div>
                        </div>

                        <!-- Right Textarea & Captcha Column -->
                        <div class="prod-form-right-col">
                            <div class="prod-form-group" style="height: calc(100% - 130px); min-height: 150px;">
                                <label for="enquiryMsg" class="sr-only">Describe Your Requirements In Detail</label>
                                <textarea id="enquiryMsg" name="message" class="prod-textarea-control"
                                    placeholder="Describe Your Requirements In Detail..."
                                    required>Please provide quotation, warranty details, and technical specification sheet for <?= esc($product['name']) ?> (Code: <?= esc($product['code'] ?? '1100') ?>).</textarea>
                            </div>

                            <!-- Bot Verification Badge -->
                            <div class="prod-captcha-box">
                                <label class="captcha-checkbox-wrap">
                                    <input type="checkbox" id="captchaCheck" name="captcha_verified" checked required>
                                    <span class="custom-checkbox"></span>
                                    <span class="captcha-text">I'm not a robot</span>
                                </label>
                                <div class="captcha-badge-logo">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#007bff"
                                        stroke-width="2">
                                        <polyline points="23 4 23 10 17 10"></polyline>
                                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                    </svg>
                                    <span
                                        style="font-size: 9px; color: #888; display: block; line-height: 1;">reCAPTCHA</span>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="btnProductEnquirySubmit" class="btn-prod-send-email">
                                <span class="btn-text">SEND EMAIL</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" style="margin-left: 8px;">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                            </button>

                        </div>

                    </div>

                    <!-- AJAX Feedback Banner -->
                    <div id="productEnquiryFeedback" class="prod-enquiry-feedback" style="display: none;"></div>

                </form>

            </div>

        </div>
    </section>


    <!-- 4. Related Apparatus in This Laboratory -->
    <?php if (!empty($product['related'])): ?>
        <section class="prod-related-section">
            <div class="container-custom">
                <div class="cat-section-header-flex fade-up">
                    <div>
                        <span class="section-tag">COMPLEMENTARY APPARATUS</span>
                        <h2 class="section-heading" style="font-size: clamp(24px, 3.5vw, 38px);">OTHER EQUIPMENT IN
                            <?= strtoupper(esc($product['category_name'] ?? 'LABORATORY')) ?></h2>
                    </div>
                    <?php if (!empty($product['category_slug'])): ?>
                        <a href="<?= base_url('category/' . esc($product['category_slug'])) ?>" class="section-view-all">VIEW
                            COMPLETE LAB DIRECTORY &rarr;</a>
                    <?php endif; ?>
                </div>

                <div class="prod-related-grid">
                    <?php foreach ($product['related'] as $rIdx => $relItem): ?>
                        <a href="<?= base_url('product/' . esc($relItem['slug'])) ?>" class="prod-related-card fade-up"
                            data-delay="<?= $rIdx * 80 ?>">
                            <div class="prod-rel-img-box">
                                <img src="<?= (strpos($relItem['img'], 'http') === 0) ? esc($relItem['img']) : base_url(esc($relItem['img'])) ?>"
                                    alt="<?= esc($relItem['name']) ?>" loading="lazy">
                                <span class="prod-rel-code">CODE: <?= esc($relItem['code']) ?></span>
                            </div>
                            <div class="prod-rel-body">
                                <h3 class="prod-rel-title"><?= esc($relItem['name']) ?></h3>
                                <span class="prod-rel-link">View Technical Specifications &rarr;</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?= $this->endSection() ?>

<?= $this->section('extra_scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mainImg = document.getElementById('mainProductImage');
        const productName = <?= json_encode($product['name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const productCode = <?= json_encode($product['code'] ?? '1100(A)', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        // Gallery thumbnail switcher + dynamic feature image preview
        const thumbs = Array.from(document.querySelectorAll('.prod-gallery-thumb'));
        const imageBadge = document.querySelector('.prod-image-overlay-badge');
        const defaultImgSrc = mainImg ? mainImg.getAttribute('src') : '';
        const defaultImgAlt = mainImg ? mainImg.getAttribute('alt') : '';
        const defaultBadgeText = imageBadge ? imageBadge.textContent : 'AMBROS PRECISION';

        const swapMainImage = (src, alt, badgeText = null) => {
            if (!mainImg || !src) return;
            const currentSrc = mainImg.getAttribute('src');
            if (currentSrc !== src) {
                mainImg.classList.add('is-swapping');
                setTimeout(() => {
                    mainImg.src = src;
                    mainImg.alt = alt || defaultImgAlt;
                    mainImg.classList.remove('is-swapping');
                }, 120);
            } else if (alt) {
                mainImg.alt = alt;
            }
            if (imageBadge) {
                imageBadge.textContent = badgeText || defaultBadgeText;
            }
            thumbs.forEach(t => {
                t.classList.toggle('active', t.getAttribute('data-img-src') === src);
            });
        };

        thumbs.forEach(btn => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-img-src');
                const alt = btn.getAttribute('data-img-alt');
                swapMainImage(src, alt, defaultBadgeText);
            });
        });

        // Product Customization Checkboxes (Standard vs Customized build)
        const checkboxes = Array.from(document.querySelectorAll('.custom-feature-checkbox'));
        let featureImgHistory = [];
        const statusBadge = document.getElementById('customStatusBadge');
        const clearBtn = document.getElementById('clearCustomizationsBtn');
        const quoteBtnText = document.getElementById('prodQuoteBtnText');
        const configInput = document.getElementById('productConfigInput');
        const hiddenInput = document.getElementById('selectedVariationsInput');
        const configPill = document.getElementById('enquiryConfigPill');
        const chipsContainer = document.getElementById('enquiryVariationChips');
        const selectedFeaturesBlock = document.getElementById('selectedFeaturesBlock');
        const selectedFeaturesDescList = document.getElementById('selectedFeaturesDescList');
        const selectedFeaturesDescCount = document.getElementById('selectedFeaturesDescCount');
        const enquiryMsg = document.getElementById('enquiryMsg');
        const waBtn = document.getElementById('prodWhatsappBtn');
        let userEditedMsg = false;

        if (enquiryMsg) {
            enquiryMsg.addEventListener('input', () => {
                userEditedMsg = true;
            });
        }

        const syncCustomizations = () => {
            const checked = checkboxes.filter(cb => cb.checked);
            const selected = checked.map(cb => cb.value);
            const isCustom = checked.length > 0;

            checkboxes.forEach(cb => {
                const row = cb.closest('.prod-customize-item');
                if (row) row.classList.toggle('is-selected', cb.checked);
            });

            if (statusBadge) {
                statusBadge.textContent = isCustom ? `Custom • ${checked.length} added` : 'Standard';
                statusBadge.classList.toggle('is-standard', !isCustom);
            }

            if (clearBtn) {
                clearBtn.style.display = isCustom ? 'inline-block' : 'none';
            }

            if (quoteBtnText) {
                quoteBtnText.textContent = isCustom
                    ? `REQUEST CUSTOM QUOTE (${checked.length})`
                    : 'REQUEST QUOTATION';
            }

            if (configInput) configInput.value = isCustom ? 'Customized' : 'Standard';
            if (hiddenInput) hiddenInput.value = selected.join(', ');

            if (configPill) {
                configPill.textContent = isCustom ? 'Customized Product' : 'Standard Product';
                configPill.classList.toggle('is-standard', !isCustom);
            }

            // Show detailed descriptions card on the right side for checked features that have a description
            if (selectedFeaturesBlock && selectedFeaturesDescList) {
                const withDesc = checked.filter(cb => (cb.getAttribute('data-feature-desc') || '').trim() !== '');
                if (withDesc.length > 0) {
                    selectedFeaturesBlock.style.display = '';
                    if (selectedFeaturesDescCount) {
                        selectedFeaturesDescCount.textContent = `${withDesc.length} selected`;
                    }
                    selectedFeaturesDescList.innerHTML = withDesc.map(cb => {
                        const fId = cb.getAttribute('data-custom-id');
                        const fTitle = cb.value;
                        const fTag = (cb.getAttribute('data-feature-tag') || '').trim();
                        const fDesc = (cb.getAttribute('data-feature-desc') || '').trim();
                        return `
                            <div class="prod-selected-feature-card">
                                <div class="prod-selected-feature-head">
                                    <div class="prod-selected-feature-title-wrap">
                                        ${fTag ? `<span class="prod-customize-tag">${escapeHtml(fTag)}</span>` : ''}
                                        <strong class="prod-selected-feature-title">${escapeHtml(fTitle)}</strong>
                                    </div>
                                    <button type="button" class="prod-selected-feature-remove" data-uncheck-id="${escapeHtml(fId)}" aria-label="Remove ${escapeHtml(fTitle)}" title="Remove feature">&times;</button>
                                </div>
                                <p class="prod-selected-feature-desc">${escapeHtml(fDesc)}</p>
                            </div>
                        `;
                    }).join('');

                    selectedFeaturesDescList.querySelectorAll('button[data-uncheck-id]').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const id = btn.getAttribute('data-uncheck-id');
                            const target = checkboxes.find(c => c.getAttribute('data-custom-id') === id);
                            if (target) {
                                target.checked = false;
                                updateImageForCheckedFeatures();
                                syncCustomizations();
                            }
                        });
                    });
                } else {
                    selectedFeaturesBlock.style.display = 'none';
                    selectedFeaturesDescList.innerHTML = '';
                }
            }

            if (chipsContainer) {
                if (!isCustom) {
                    chipsContainer.innerHTML = `<span class="prod-enq-var-hint">No custom features selected — check options on the left to customize this product.</span>`;
                } else {
                    chipsContainer.innerHTML = checked.map(cb => `
                        <span class="prod-enq-var-chip">
                            ${escapeHtml(cb.value)}
                            <button type="button" data-uncheck-id="${escapeHtml(cb.getAttribute('data-custom-id'))}" aria-label="Remove ${escapeHtml(cb.value)}">&times;</button>
                        </span>
                    `).join('');
                    chipsContainer.querySelectorAll('button[data-uncheck-id]').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const id = btn.getAttribute('data-uncheck-id');
                            const target = checkboxes.find(c => c.getAttribute('data-custom-id') === id);
                            if (target) {
                                target.checked = false;
                                updateImageForCheckedFeatures();
                                syncCustomizations();
                            }
                        });
                    });
                }
            }

            if (enquiryMsg && !userEditedMsg) {
                if (isCustom) {
                    enquiryMsg.value = `Please provide a quotation and feasibility details for a CUSTOMIZED ${productName} (Code: ${productCode}) with the following added features:\n- ${selected.join('\n- ')}`;
                } else {
                    enquiryMsg.value = `Please provide quotation, warranty details, and technical specification sheet for ${productName} (Code: ${productCode}).`;
                }
            }

            if (waBtn) {
                const msg = isCustom
                    ? `Hello Mohan Brothers, I would like a quote for a CUSTOMIZED ${productName} (Code: ${productCode}) with features: ${selected.join(', ')}.`
                    : `Hello Mohan Brothers, I am interested in ${productName} (Code: ${productCode}).`;
                waBtn.href = `https://api.whatsapp.com/send?phone=919810000000&text=${encodeURIComponent(msg)}`;
            }
        };

        const updateImageForCheckedFeatures = () => {
            // Keep only still-checked feature IDs that have an image
            featureImgHistory = featureImgHistory.filter(id => {
                const cb = checkboxes.find(c => c.getAttribute('data-custom-id') === id);
                return cb && cb.checked && cb.getAttribute('data-feature-img');
            });

            if (featureImgHistory.length > 0) {
                const lastId = featureImgHistory[featureImgHistory.length - 1];
                const lastCb = checkboxes.find(c => c.getAttribute('data-custom-id') === lastId);
                if (lastCb) {
                    const img = lastCb.getAttribute('data-feature-img');
                    const alt = lastCb.getAttribute('data-feature-img-alt') || lastCb.value;
                    const tag = lastCb.getAttribute('data-feature-tag') || 'Feature';
                    swapMainImage(img, alt, `PREVIEW: ${tag.toUpperCase()}`);
                    return;
                }
            }

            // Fallback: check any other checked feature with an image
            const fallback = checkboxes.find(c => c.checked && c.getAttribute('data-feature-img'));
            if (fallback) {
                const img = fallback.getAttribute('data-feature-img');
                const alt = fallback.getAttribute('data-feature-img-alt') || fallback.value;
                const tag = fallback.getAttribute('data-feature-tag') || 'Feature';
                featureImgHistory.push(fallback.getAttribute('data-custom-id'));
                swapMainImage(img, alt, `PREVIEW: ${tag.toUpperCase()}`);
                return;
            }

            // Otherwise revert to the base product image
            swapMainImage(defaultImgSrc, defaultImgAlt, defaultBadgeText);
        };

        checkboxes.forEach(cb => cb.addEventListener('change', () => {
            const id = cb.getAttribute('data-custom-id');
            const hasImg = Boolean(cb.getAttribute('data-feature-img'));
            if (cb.checked && hasImg) {
                featureImgHistory = featureImgHistory.filter(item => item !== id);
                featureImgHistory.push(id);
                updateImageForCheckedFeatures();
            } else if (!cb.checked && hasImg) {
                updateImageForCheckedFeatures();
            }
            syncCustomizations();
        }));

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                checkboxes.forEach(cb => { cb.checked = false; });
                featureImgHistory = [];
                swapMainImage(defaultImgSrc, defaultImgAlt, defaultBadgeText);
                syncCustomizations();
            });
        }

        const prodEnquiryForm = document.getElementById('productQuickEnquiryForm');
        if (prodEnquiryForm) {
            prodEnquiryForm.addEventListener('reset', () => {
                userEditedMsg = false;
                featureImgHistory = [];
                setTimeout(() => {
                    swapMainImage(defaultImgSrc, defaultImgAlt, defaultBadgeText);
                    syncCustomizations();
                }, 0);
            });
        }

        if (checkboxes.length) {
            syncCustomizations();
        }
    });
</script>
<?= $this->endSection() ?>