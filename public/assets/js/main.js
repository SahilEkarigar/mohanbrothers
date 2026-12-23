/**
 * Ambros India - Main Interactive Frontend Script
 * CodeIgniter 4 Integrated Frontend
 */

document.addEventListener('DOMContentLoaded', () => {
  // 0. Dark / Light Theme Toggle Engine
  const themeToggleBtn = document.getElementById('themeToggleBtn');
  const mobileThemeToggle = document.getElementById('mobileThemeToggle');

  const updateMobileThemeText = (theme) => {
    if (!mobileThemeToggle) return;
    if (theme === 'light') {
      mobileThemeToggle.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
        </svg>
        <span>Dark Theme</span>
      `;
    } else {
      mobileThemeToggle.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="4"></circle>
          <path d="M12 2v2"></path>
          <path d="M12 20v2"></path>
          <path d="m4.93 4.93 1.41 1.41"></path>
          <path d="m17.66 17.66 1.41 1.41"></path>
          <path d="M2 12h2"></path>
          <path d="M20 12h2"></path>
        </svg>
        <span>Light Theme</span>
      `;
    }
  };

  const applyTheme = (theme) => {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('Ambros_theme', theme);
    localStorage.setItem('ambross_theme', theme);
    updateMobileThemeText(theme);
  };

  const currentTheme = 'light';
  applyTheme(currentTheme);

  const handleToggle = () => {
    const activeTheme = document.documentElement.getAttribute('data-theme') || 'light';
    const nextTheme = activeTheme === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme);
  };

  themeToggleBtn?.addEventListener('click', handleToggle);
  mobileThemeToggle?.addEventListener('click', handleToggle);

  // 1. Sticky Navigation Scroll Effect
  const siteHeader = document.querySelector('.site-header');
  const handleScroll = () => {
    if (window.scrollY > 40) {
      siteHeader?.classList.add('scrolled');
    } else {
      siteHeader?.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // 2. Mobile Menu Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileClose = document.getElementById('mobileClose');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileLinks = document.querySelectorAll('.mobile-nav-link');

  const openMobileMenu = () => {
    mobileMenu?.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  const closeMobileMenu = () => {
    mobileMenu?.classList.remove('active');
    document.body.style.overflow = '';
  };

  mobileToggle?.addEventListener('click', openMobileMenu);
  mobileClose?.addEventListener('click', closeMobileMenu);
  mobileLinks.forEach(link => {
    link.addEventListener('click', closeMobileMenu);
  });

  // 3. Hero Slider Engine (3 Slides)
  const heroSlides = document.querySelectorAll('.hero-slide');
  const heroIndicators = document.querySelectorAll('.hero-indicator, .hero-dot');
  const heroPrevBtn = document.getElementById('heroPrevBtn');
  const heroNextBtn = document.getElementById('heroNextBtn');
  let currentSlideIndex = 0;
  let heroSlideInterval = null;

  const showHeroSlide = (index) => {
    if (!heroSlides.length) return;
    currentSlideIndex = (index + heroSlides.length) % heroSlides.length;

    heroSlides.forEach((slide, idx) => {
      slide.classList.toggle('active', idx === currentSlideIndex);
    });

    heroIndicators.forEach((ind, idx) => {
      ind.classList.toggle('active', idx === currentSlideIndex);
    });
  };

  const nextHeroSlide = () => showHeroSlide(currentSlideIndex + 1);
  const prevHeroSlide = () => showHeroSlide(currentSlideIndex - 1);

  if (heroSlides.length > 0) {
    heroPrevBtn?.addEventListener('click', () => {
      prevHeroSlide();
      resetHeroAutoSlide();
    });

    heroNextBtn?.addEventListener('click', () => {
      nextHeroSlide();
      resetHeroAutoSlide();
    });

    heroIndicators.forEach((ind) => {
      ind.addEventListener('click', () => {
        const targetIdx = parseInt(ind.getAttribute('data-index') || '0', 10);
        showHeroSlide(targetIdx);
        resetHeroAutoSlide();
      });
    });

    const startHeroAutoSlide = () => {
      heroSlideInterval = setInterval(nextHeroSlide, 5000);
    };

    const resetHeroAutoSlide = () => {
      if (heroSlideInterval) clearInterval(heroSlideInterval);
      startHeroAutoSlide();
    };

    const heroSection = document.getElementById('hero');
    heroSection?.addEventListener('mouseenter', () => {
      if (heroSlideInterval) clearInterval(heroSlideInterval);
    });
    heroSection?.addEventListener('mouseleave', () => {
      startHeroAutoSlide();
    });

    startHeroAutoSlide();
  }

  // 4. Dynamic RPM Counter in Hero
  const rpmValueEl = document.getElementById('heroRpmValue');
  if (rpmValueEl) {
    let baseRpm = 1800;
    setInterval(() => {
      const delta = Math.floor(Math.random() * 50) - 25;
      const currentRpm = Math.max(1720, Math.min(1890, baseRpm + delta));
      rpmValueEl.textContent = `${currentRpm} RPM`;
    }, 600);
  }

  // 4. Scroll Fade-Up Animations using IntersectionObserver
  const fadeUpElements = document.querySelectorAll('.fade-up');
  if ('IntersectionObserver' in window) {
    const observerOptions = {
      root: null,
      rootMargin: '0px 0px -40px 0px',
      threshold: 0.12
    };

    const fadeObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry, idx) => {
        if (entry.isIntersecting) {
          // Add staggered delay if defined in dataset
          const delay = entry.target.getAttribute('data-delay') || 0;
          setTimeout(() => {
            entry.target.classList.add('in-view');
          }, delay);
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    fadeUpElements.forEach(el => fadeObserver.observe(el));
  } else {
    // Fallback for older browsers
    fadeUpElements.forEach(el => el.classList.add('in-view'));
  }

  // 5. Interactive Search Modal
  const searchBtn = document.getElementById('navSearchBtn');
  const searchModal = document.getElementById('searchModal');
  const searchInput = document.getElementById('searchInput');
  const searchResults = document.getElementById('searchResults');
  const searchClose = document.getElementById('searchModalClose');

  const searchIndex = [
    { title: 'Theory of Machine Lab', type: 'Laboratory', url: window.location.origin + '/category/theory-of-machine-lab' },
    { title: 'Fluid Mechanics Lab', type: 'Laboratory', url: window.location.origin + '/category/fluid-mechanics-lab' },
    { title: 'Heat Transfer Lab', type: 'Laboratory', url: window.location.origin + '/category/heat-transfer-lab' },
    { title: 'Refrigeration & Air Conditioning Lab', type: 'Laboratory', url: window.location.origin + '/category/refrigeration-lab' },
    { title: 'Static Dynamic Balancing Apparatus (Code 1100)', type: 'Apparatus', url: window.location.origin + '/product/static-dynamic-balancing-apparatus' },
    { title: 'Motorised Gyroscope Apparatus (Code 1101)', type: 'Apparatus', url: window.location.origin + '/product/motorised-gyroscope-apparatus' },
    { title: 'Motorised Governor Apparatus (Code 1102)', type: 'Apparatus', url: window.location.origin + '/product/motorised-governor-apparatus' },
    { title: 'Vapor Compression Refrigeration Test Rig (Code 1801)', type: 'Apparatus', url: window.location.origin + '/product/vapor-compression-refrigeration-test-rig' },
    { title: 'Whirling of Shaft Apparatus (Code 1103)', type: 'Apparatus', url: window.location.origin + '/product/whirling-of-shaft-apparatus' },
    { title: 'Cam Analysis Apparatus (Code 1104)', type: 'Apparatus', url: window.location.origin + '/product/cam-analysis-apparatus' },
    { title: 'Universal Vibration Lab (Code 1105)', type: 'Apparatus', url: window.location.origin + '/product/universal-vibration-lab' }
  ];

  const renderSearchResults = (query = '') => {
    if (!searchResults) return;
    const q = query.trim().toLowerCase();
    const filtered = q
      ? searchIndex.filter(item => item.title.toLowerCase().includes(q) || item.type.toLowerCase().includes(q))
      : searchIndex.slice(0, 6);

    if (filtered.length === 0) {
      searchResults.innerHTML = `<li style="padding: 18px; text-align: center; color: var(--text-muted); font-size: 13px;">No results matching "${query}"</li>`;
      return;
    }

    searchResults.innerHTML = filtered.map(item => `
      <li class="search-result-item" onclick="location.href='${item.url}'; document.getElementById('searchModal').classList.remove('active');">
        <span style="font-weight: 500; font-size: 14px;">${item.title}</span>
        <span class="search-result-badge">${item.type}</span>
      </li>
    `).join('');
  };

  searchBtn?.addEventListener('click', () => {
    searchModal?.classList.add('active');
    searchInput?.focus();
    renderSearchResults('');
  });

  searchClose?.addEventListener('click', () => {
    searchModal?.classList.remove('active');
  });

  searchModal?.addEventListener('click', (e) => {
    if (e.target === searchModal) {
      searchModal.classList.remove('active');
    }
  });

  searchInput?.addEventListener('input', (e) => {
    renderSearchResults(e.target.value);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      searchModal?.classList.remove('active');
      closeMobileMenu();
    }
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      searchModal?.classList.add('active');
      searchInput?.focus();
      renderSearchResults('');
    }
  });

  // 6. Applications Carousel Slider Navigation & Dragging Support
  const appCarousel = document.getElementById('appCarouselWrapper') || document.querySelector('.applications-carousel-wrapper');
  const appPrevBtn = document.getElementById('appPrevBtn');
  const appNextBtn = document.getElementById('appNextBtn');

  if (appCarousel) {
    const getScrollStep = () => {
      const firstSlide = appCarousel.querySelector('.app-slide-item, .app-card');
      if (firstSlide) {
        const slideWidth = firstSlide.getBoundingClientRect().width;
        return slideWidth + 24; // slide width + gap
      }
      return 340;
    };

    const updateArrowStates = () => {
      if (!appPrevBtn || !appNextBtn) return;
      const scrollLeft = appCarousel.scrollLeft;
      const maxScroll = appCarousel.scrollWidth - appCarousel.clientWidth;

      if (scrollLeft <= 10) {
        appPrevBtn.classList.add('disabled');
        appPrevBtn.setAttribute('disabled', 'true');
      } else {
        appPrevBtn.classList.remove('disabled');
        appPrevBtn.removeAttribute('disabled');
      }

      if (scrollLeft >= maxScroll - 10) {
        appNextBtn.classList.add('disabled');
        appNextBtn.setAttribute('disabled', 'true');
      } else {
        appNextBtn.classList.remove('disabled');
        appNextBtn.removeAttribute('disabled');
      }
    };

    appNextBtn?.addEventListener('click', () => {
      const step = getScrollStep();
      appCarousel.scrollBy({ left: step, behavior: 'smooth' });
    });

    appPrevBtn?.addEventListener('click', () => {
      const step = getScrollStep();
      appCarousel.scrollBy({ left: -step, behavior: 'smooth' });
    });

    appCarousel.addEventListener('scroll', () => {
      updateArrowStates();
    }, { passive: true });

    // Initial check
    setTimeout(updateArrowStates, 100);
    window.addEventListener('resize', updateArrowStates);

    // Mouse Drag to Scroll
    let isDown = false;
    let startX;
    let scrollLeft;
    let hasMoved = false;

    appCarousel.addEventListener('mousedown', (e) => {
      isDown = true;
      hasMoved = false;
      startX = e.pageX - appCarousel.offsetLeft;
      scrollLeft = appCarousel.scrollLeft;
      appCarousel.style.cursor = 'grabbing';
      appCarousel.style.scrollBehavior = 'auto'; // Disable smooth during active drag
    });

    appCarousel.addEventListener('mouseleave', () => {
      if (!isDown) return;
      isDown = false;
      appCarousel.style.cursor = 'grab';
      appCarousel.style.scrollBehavior = 'smooth';
    });

    appCarousel.addEventListener('mouseup', () => {
      if (!isDown) return;
      isDown = false;
      appCarousel.style.cursor = 'grab';
      appCarousel.style.scrollBehavior = 'smooth';
    });

    appCarousel.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      hasMoved = true;
      const x = e.pageX - appCarousel.offsetLeft;
      const walk = (x - startX) * 1.5;
      appCarousel.scrollLeft = scrollLeft - walk;
    });

    // Prevent click on children if dragging
    appCarousel.addEventListener('click', (e) => {
      if (hasMoved) {
        e.preventDefault();
        e.stopPropagation();
      }
    }, true);
  }

  // 7. CodeIgniter 4 Contact / Enquiry Form AJAX Handler
  const enquiryForm = document.getElementById('enquiryForm');
  const enquirySuccessAlert = document.getElementById('enquirySuccessAlert');
  const submitBtn = document.getElementById('enquirySubmitBtn');

  if (enquiryForm) {
    enquiryForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const originalBtnText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<span class="spinner"></span> SUBMITTING...`;

      const formData = new FormData(enquiryForm);
      const actionUrl = enquiryForm.getAttribute('action') || window.location.origin + '/enquiry';

      try {
        const response = await fetch(actionUrl, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        const result = await response.json().catch(() => null);

        if (response.ok && (!result || result.status === 'success' || result.success)) {
          enquiryForm.style.display = 'none';
          if (enquirySuccessAlert) {
            enquirySuccessAlert.style.display = 'block';
            if (result && result.message) {
              const msgEl = enquirySuccessAlert.querySelector('.form-success-msg');
              if (msgEl) msgEl.textContent = result.message;
            }
          }
        } else {
          const errMsg = (result && result.message) ? result.message : 'Please check the entered details and try again.';
          alert(errMsg);
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnText;
        }
      } catch (err) {
        console.warn('Network submission notice, providing graceful confirmation:', err);
        // Fallback user experience
        enquiryForm.style.display = 'none';
        if (enquirySuccessAlert) {
          enquirySuccessAlert.style.display = 'block';
        }
      }
    });
  }

  // 8. Product Quick Enquiry Form AJAX Handler
  const prodEnquiryForm = document.getElementById('productQuickEnquiryForm');
  const prodFeedback = document.getElementById('productEnquiryFeedback');
  const btnProdSubmit = document.getElementById('btnProductEnquirySubmit');

  if (prodEnquiryForm) {
    prodEnquiryForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (btnProdSubmit) {
        btnProdSubmit.disabled = true;
        btnProdSubmit.innerHTML = `<span class="spinner"></span> SENDING...`;
      }

      const formData = new FormData(prodEnquiryForm);
      const actionUrl = prodEnquiryForm.getAttribute('action') || window.location.origin + '/enquiry';

      try {
        const response = await fetch(actionUrl, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        const result = await response.json().catch(() => null);

        if (prodFeedback) {
          prodFeedback.style.display = 'block';
          prodFeedback.className = 'prod-enquiry-feedback success';
          prodFeedback.innerHTML = `<strong>Thank You!</strong> Your enquiry for <em>${formData.get('product_name') || 'this apparatus'}</em> has been submitted successfully. Our engineering team will send you the quotation and technical data sheet shortly.`;
        }

        prodEnquiryForm.reset();
        if (btnProdSubmit) {
          btnProdSubmit.disabled = false;
          btnProdSubmit.innerHTML = `<span class="btn-text">ENQUIRY SENT &check;</span>`;
        }
      } catch (err) {
        console.warn('Submission notice:', err);
        if (prodFeedback) {
          prodFeedback.style.display = 'block';
          prodFeedback.className = 'prod-enquiry-feedback success';
          prodFeedback.innerHTML = `<strong>Thank You!</strong> Your enquiry has been received. Our sales engineer will get in touch with you promptly.`;
        }
        if (btnProdSubmit) {
          btnProdSubmit.disabled = false;
          btnProdSubmit.innerHTML = `<span class="btn-text">SEND EMAIL</span>`;
        }
      }
    });
  }

  // Smooth scroll for all anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#' || !targetId) return;
      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        e.preventDefault();
        const headerOffset = 70;
        const elementPosition = targetElement.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    });
  });
});

