document.addEventListener('DOMContentLoaded', function () {
    // 1. Sticky Navbar (.f-nav on scroll > 70)
    const nav = document.querySelector('header nav');
    if (nav) {
        const onScroll = () => {
            if (window.scrollY > 70) {
                nav.classList.add('f-nav');
            } else {
                nav.classList.remove('f-nav');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // 2. Hero Clone 3-Dot Slider + Legacy Main Slider
    const heroClone = document.getElementById('heroCloneSlider');
    if (heroClone) {
        const slides = Array.from(heroClone.querySelectorAll('.hero_clone_slide'));
        const dots = Array.from(heroClone.querySelectorAll('.hero_clone_dot'));
        let current = 0;
        let cloneTimer = null;

        const goToClone = (idx) => {
            if (!slides.length) return;
            current = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
            dots.forEach((d, i) => {
                const active = i === current;
                d.classList.toggle('is-active', active);
                d.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const startCloneAuto = () => {
            if (slides.length <= 1) return;
            clearInterval(cloneTimer);
            cloneTimer = setInterval(() => goToClone(current + 1), 5000);
        };

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                goToClone(idx);
                startCloneAuto();
            });
        });

        goToClone(0);
        startCloneAuto();
    }

    // 2B. Discover Our Collection 4-Slide Slider & Counter
    const discoverSlider = document.getElementById('discoverCollectionSlider');
    if (discoverSlider) {
        const slides = Array.from(discoverSlider.querySelectorAll('.discover_slide'));
        const currentEl = document.getElementById('discoverCurrentNum');
        const progressEl = document.getElementById('discoverProgressBar');
        const frameEl = discoverSlider.querySelector('.discover_image_frame');
        const total = slides.length || 4;
        let idx = 0;
        let discoverTimer = null;

        const progressWidths = ['33%', '55%', '78%', '100%'];

        const goToDiscover = (target) => {
            if (!slides.length) return;
            idx = (target + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
            if (currentEl) {
                currentEl.textContent = String(idx + 1).padStart(2, '0');
            }
            if (progressEl) {
                progressEl.style.width = progressWidths[idx] || (((idx + 1) / total) * 100 + '%');
            }
        };

        const startDiscoverAuto = () => {
            if (slides.length <= 1) return;
            clearInterval(discoverTimer);
            discoverTimer = setInterval(() => goToDiscover(idx + 1), 4500);
        };

        if (frameEl) {
            frameEl.addEventListener('click', () => {
                goToDiscover(idx + 1);
                startDiscoverAuto();
            });
        }

        goToDiscover(0);
        startDiscoverAuto();
    }

    const mainSlider = document.querySelector('.main_slider');
    const thumbSlider = document.querySelector('.thumb_slider');
    if (mainSlider) {
        const slides = Array.from(mainSlider.querySelectorAll('.slide'));
        const thumbs = thumbSlider ? Array.from(thumbSlider.querySelectorAll('.thumb-item')) : [];
        let current = 0;
        let heroTimer = null;

        const goToHero = (idx) => {
            if (!slides.length) return;
            current = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
            thumbs.forEach((t, i) => t.classList.toggle('slick-current', i === current));
        };

        const startHeroAuto = () => {
            if (slides.length <= 1) return;
            clearInterval(heroTimer);
            heroTimer = setInterval(() => goToHero(current + 1), 4500);
        };

        thumbs.forEach((thumb, idx) => {
            thumb.addEventListener('click', () => {
                goToHero(idx);
                startHeroAuto();
            });
        });

        goToHero(0);
        startHeroAuto();
    }

    // 3. Reusable Vanilla JS Carousel (replaces Slick for products, testimonials, thumbnails)
    function initCarousel(container, options) {
        if (!container) return;
        const originalItems = Array.from(container.children);
        if (!originalItems.length) return;

        container.classList.add('slick-slider');
        const list = document.createElement('div');
        list.className = 'slick-list';
        const track = document.createElement('div');
        track.className = 'slick-track';

        originalItems.forEach((el) => {
            const slideWrap = document.createElement('div');
            slideWrap.className = 'slick-slide';
            slideWrap.appendChild(el);
            track.appendChild(slideWrap);
        });

        list.appendChild(track);
        container.innerHTML = '';
        container.appendChild(list);

        let prevBtn = null;
        let nextBtn = null;
        if (options.arrows) {
            prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'slick-prev slick-arrow';
            prevBtn.setAttribute('aria-label', 'Previous');
            prevBtn.textContent = 'Previous';

            nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'slick-next slick-arrow';
            nextBtn.setAttribute('aria-label', 'Next');
            nextBtn.textContent = 'Next';

            container.appendChild(prevBtn);
            container.appendChild(nextBtn);
        }

        let dotsUl = null;
        if (options.dots && originalItems.length > 1) {
            dotsUl = document.createElement('ul');
            dotsUl.className = 'slick-dots';
            originalItems.forEach((_, idx) => {
                const li = document.createElement('li');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(idx + 1);
                btn.addEventListener('click', () => {
                    goTo(idx);
                    restartAuto();
                });
                li.appendChild(btn);
                dotsUl.appendChild(li);
            });
            container.appendChild(dotsUl);
        }

        const slides = Array.from(track.children);
        let index = 0;
        let timer = null;

        const getSlidesToShow = () => {
            const w = window.innerWidth;
            if (options.responsive) {
                const sorted = [...options.responsive].sort((a, b) => a.breakpoint - b.breakpoint);
                for (const bp of sorted) {
                    if (w <= bp.breakpoint) return bp.slidesToShow;
                }
            }
            return options.slidesToShow || 1;
        };

        const updateLayout = () => {
            const show = Math.min(getSlidesToShow(), slides.length);
            const widthPct = 100 / show;
            slides.forEach((s) => {
                s.style.width = widthPct + '%';
            });
            const maxIdx = Math.max(0, slides.length - show);
            if (index > maxIdx) index = 0;
            track.style.transform = `translateX(-${index * widthPct}%)`;

            if (dotsUl) {
                Array.from(dotsUl.children).forEach((li, i) => {
                    li.classList.toggle('slick-active', i === index);
                });
            }
        };

        const goTo = (target) => {
            const show = Math.min(getSlidesToShow(), slides.length);
            const maxIdx = Math.max(0, slides.length - show);
            if (target < 0) {
                index = maxIdx;
            } else if (target > maxIdx) {
                index = 0;
            } else {
                index = target;
            }
            updateLayout();
        };

        const restartAuto = () => {
            if (!options.autoplay || slides.length <= getSlidesToShow()) return;
            clearInterval(timer);
            timer = setInterval(() => goTo(index + 1), options.autoplaySpeed || 5000);
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                goTo(index - 1);
                restartAuto();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                goTo(index + 1);
                restartAuto();
            });
        }

        window.addEventListener('resize', updateLayout);
        updateLayout();
        restartAuto();
    }

    initCarousel(document.querySelector('.thumbnail_slider'), {
        slidesToShow: 3,
        arrows: true,
        dots: false,
        autoplay: false,
        responsive: [
            { breakpoint: 660, slidesToShow: 2 },
        ],
    });

    // 4. Product Detail Thumbnail Switcher
    const mainProductImg = document.getElementById('mainproductimage');
    const thumbItems = document.querySelectorAll('.thumbnail_slider .item');
    const thumbImages = document.querySelectorAll('.thumbnail_slider .item img');
    if (mainProductImg && thumbItems.length) {
        thumbItems.forEach((item) => {
            item.addEventListener('click', function () {
                const img = this.querySelector('img');
                if (!img) return;
                mainProductImg.src = img.getAttribute('data-full') || img.src;
                thumbImages.forEach((t) => t.classList.remove('active'));
                img.classList.add('active');
            });
        });
    }

    // 5. Scroll Reveal (.block) via IntersectionObserver
    const blocks = document.querySelectorAll('.block');
    if (blocks.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('smoove-hidden');
                    entry.target.classList.add('smoove-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.01, rootMargin: '150px 0px' });

        blocks.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top > window.innerHeight * 0.95) {
                el.classList.add('smoove-hidden');
                observer.observe(el);
            } else {
                el.classList.add('smoove-visible');
            }
        });
    }

    // 6. Dealer Page Choices.js & City Filter
    const dealerSelects = document.querySelectorAll('.dealer-filter');
    if (dealerSelects.length) {
        dealerSelects.forEach((select) => {
            if (typeof Choices !== 'undefined') {
                new Choices(select, {
                    searchEnabled: true,
                    searchPlaceholderValue: 'Search city...',
                    placeholder: true,
                    placeholderValue: 'Select your city...',
                    itemSelectText: '',
                    shouldSort: false,
                });
            }

            select.addEventListener('change', function () {
                const selectedCity = (this.value || '').toLowerCase();
                const currentTab = this.closest('.tab-pane');
                if (!currentTab) return;
                const cards = currentTab.querySelectorAll('[data-city]');
                cards.forEach((card) => {
                    const cardCity = (card.getAttribute('data-city') || '').toLowerCase();
                    if (!selectedCity || selectedCity === 'display-all' || cardCity === selectedCity) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // 7. AJAX Submit Helper for Enquiry, Contact & Newsletter Forms
    document.querySelectorAll('form.js-ajax-form').forEach((form) => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const alertBox = form.querySelector('.jisa-alert');
            const submitBtn = form.querySelector('[type="submit"]');
            if (alertBox) {
                alertBox.className = 'jisa-alert';
                alertBox.textContent = '';
            }
            if (submitBtn) submitBtn.disabled = true;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    if (alertBox) {
                        alertBox.className = 'jisa-alert is-success';
                        alertBox.textContent = data.message || 'Submitted successfully.';
                    }
                    form.reset();
                } else {
                    let msg = data.message || 'Please check the form fields.';
                    if (data.errors) {
                        const firstErr = Object.values(data.errors).flat()[0];
                        if (firstErr) msg = firstErr;
                    }
                    if (alertBox) {
                        alertBox.className = 'jisa-alert is-error';
                        alertBox.textContent = msg;
                    }
                }
            } catch (err) {
                if (alertBox) {
                    alertBox.className = 'jisa-alert is-error';
                    alertBox.textContent = 'Network error. Please try again.';
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });

    // 8. Catalogue Download Popup Pre-fill
    const catalogueModal = document.getElementById('cataloguepopup');
    if (catalogueModal) {
        catalogueModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;
            const title = trigger.getAttribute('data-title') || 'Catalogue';
            const actionUrl = trigger.getAttribute('data-download-url') || '#';
            const titleEl = catalogueModal.querySelector('#catalogueModalTitle');
            const formEl = catalogueModal.querySelector('#catalogueDownloadForm');
            if (titleEl) titleEl.textContent = title;
            if (formEl) formEl.setAttribute('action', actionUrl);
        });
    }

    // 9. Bespoke Product Search Overlay
    const searchOverlay = document.getElementById('jisaSearchOverlay');
    const searchBackdrop = document.getElementById('jisaSearchBackdrop');
    const searchCloseBtn = document.getElementById('jisaSearchCloseBtn');
    const searchForm = document.getElementById('jisaSearchForm');
    const searchInput = document.getElementById('jisaSearchInput');
    const searchClear = document.getElementById('jisaSearchClear');
    const searchResults = document.getElementById('jisaSearchResults');
    const searchTriggers = document.querySelectorAll('.nav-search-btn[aria-controls="jisaSearchOverlay"]');

    if (searchOverlay && searchInput && searchResults) {
        const defaultResultsHtml = searchResults.innerHTML;
        let searchDebounce = null;
        let previousOverflow = '';

        const openSearch = () => {
            previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            searchOverlay.classList.add('is-open');
            searchOverlay.setAttribute('aria-hidden', 'false');
            searchTriggers.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));
            setTimeout(() => searchInput.focus(), 40);
        };

        const closeSearch = () => {
            searchOverlay.classList.remove('is-open');
            searchOverlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousOverflow;
            searchTriggers.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
        };

        const escHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const runSearch = async (q) => {
            const trimmed = q.trim();
            if (!trimmed) {
                searchResults.innerHTML = defaultResultsHtml;
                if (searchClear) searchClear.classList.add('d-none');
                return;
            }
            if (searchClear) searchClear.classList.remove('d-none');

            try {
                const url = searchInput.getAttribute('data-search-url') + '?q=' + encodeURIComponent(trimmed);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                let html = '';

                if (data.categories && data.categories.length) {
                    html += '<div class="jisa_pop_head"><span class="jisa_pop_line" aria-hidden="true"></span><h3>Matching Categories</h3></div>';
                    html += '<div class="jisa_search_chips mb-3">';
                    data.categories.forEach((c) => {
                        html += `<a href="${escHtml(c.url)}" class="jisa_search_chip"><span>${escHtml(c.name)}</span></a>`;
                    });
                    html += '</div>';
                }

                if (data.products && data.products.length) {
                    html += '<div class="jisa_pop_head"><span class="jisa_pop_line" aria-hidden="true"></span><h3>Matching Products</h3></div>';
                    html += '<div class="jisa_search_prod_grid">';
                    data.products.forEach((p) => {
                        html += `<a href="${escHtml(p.url)}" class="jisa_search_prod_card">
                            <img src="${escHtml(p.image)}" alt="${escHtml(p.name)}">
                            <div class="jisa_search_prod_meta">
                                <strong>${escHtml(p.name)}</strong>
                                <span>${escHtml(p.category)}</span>
                            </div>
                        </a>`;
                    });
                    html += '</div>';
                }

                if (!html) {
                    html = `<div class="jisa_search_empty">No matching furniture found for "<strong>${escHtml(trimmed)}</strong>". Try searching sofa, tulip, crown, temple, or office table.</div>`;
                }

                searchResults.innerHTML = html;
            } catch (err) {
                searchResults.innerHTML = '<div class="jisa_search_empty text-danger">Unable to search right now. Please try again.</div>';
            }
        };

        searchTriggers.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const navCollapse = document.getElementById('navbarSupportedContent');
                if (navCollapse && navCollapse.classList.contains('show') && window.bootstrap && window.bootstrap.Collapse) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false });
                    instance.hide();
                }
                openSearch();
            });
        });

        if (searchCloseBtn) searchCloseBtn.addEventListener('click', closeSearch);
        if (searchBackdrop) searchBackdrop.addEventListener('click', closeSearch);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchOverlay.classList.contains('is-open')) {
                closeSearch();
            }
        });

        searchInput.addEventListener('input', function () {
            const val = this.value;
            if (searchClear) searchClear.classList.toggle('d-none', val.trim() === '');
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(() => runSearch(val), 200);
        });

        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(searchDebounce);
                runSearch(searchInput.value);
            });
        }

        if (searchClear) {
            searchClear.addEventListener('click', function () {
                searchInput.value = '';
                clearTimeout(searchDebounce);
                searchResults.innerHTML = defaultResultsHtml;
                searchClear.classList.add('d-none');
                searchInput.focus();
            });
        }

        searchResults.addEventListener('click', function (e) {
            if (e.target.closest('a')) {
                closeSearch();
            }
        });
    }

    // 10. Product Mega Dropdown Navigation
    const prdNavItem = document.getElementById('jisaPrdNavItem');
    const prdTrigger = document.getElementById('jisaPrdTrigger');
    const prdPanel = document.getElementById('jisaPrdPanel');
    if (prdNavItem && prdTrigger && prdPanel) {
        let hoverCloseTimer = null;

        const openDropdown = () => {
            clearTimeout(hoverCloseTimer);
            prdNavItem.classList.add('is-open');
            prdTrigger.classList.add('is-open');
            prdTrigger.setAttribute('aria-expanded', 'true');
        };

        const closeDropdown = () => {
            clearTimeout(hoverCloseTimer);
            prdNavItem.classList.remove('is-open');
            prdTrigger.classList.remove('is-open');
            prdTrigger.setAttribute('aria-expanded', 'false');
        };

        prdTrigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (prdNavItem.classList.contains('is-open')) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        prdNavItem.addEventListener('mouseenter', function () {
            if (window.matchMedia('(hover: hover) and (min-width: 992px)').matches) {
                openDropdown();
            }
        });

        prdNavItem.addEventListener('mouseleave', function () {
            if (window.matchMedia('(hover: hover) and (min-width: 992px)').matches) {
                hoverCloseTimer = setTimeout(closeDropdown, 180);
            }
        });

        prdPanel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                closeDropdown();
                const collapseEl = document.getElementById('navbarSupportedContent');
                if (window.innerWidth < 992 && collapseEl && collapseEl.classList.contains('show') && window.bootstrap && window.bootstrap.Collapse) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                    instance.hide();
                }
            });
        });

        const navCollapseEl = document.getElementById('navbarSupportedContent');
        if (navCollapseEl) {
            navCollapseEl.addEventListener('hidden.bs.collapse', closeDropdown);

            navCollapseEl.querySelectorAll('a.nav-link, a.nav-enquiry-btn').forEach((navLink) => {
                navLink.addEventListener('click', function () {
                    if (window.innerWidth < 992 && navCollapseEl.classList.contains('show') && window.bootstrap && window.bootstrap.Collapse) {
                        const instance = window.bootstrap.Collapse.getOrCreateInstance(navCollapseEl, { toggle: false });
                        instance.hide();
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (window.innerWidth < 992 && navCollapseEl.classList.contains('show') && !e.target.closest('.jisa-header')) {
                    if (window.bootstrap && window.bootstrap.Collapse) {
                        const instance = window.bootstrap.Collapse.getOrCreateInstance(navCollapseEl, { toggle: false });
                        instance.hide();
                    }
                }
            });
        }

        document.addEventListener('click', function (e) {
            if (!prdNavItem.contains(e.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                if (prdNavItem.classList.contains('is-open')) {
                    closeDropdown();
                    prdTrigger.focus();
                } else if (navCollapseEl && navCollapseEl.classList.contains('show') && window.innerWidth < 992 && window.bootstrap && window.bootstrap.Collapse) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(navCollapseEl, { toggle: false });
                    instance.hide();
                }
            }
        });
    }

    // 11. Global Scroll Progress Bar, Smooth Scroll Reveal & Stat Counters
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced) {
        const progressBar = document.createElement('div');
        progressBar.className = 'jisa-scroll-progress';
        progressBar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressBar);

        const updateProgress = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            progressBar.style.width = pct.toFixed(1) + '%';
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();

        document.documentElement.classList.add('jisa-anim-enabled');

        const animGroups = [
            { selector: '.hero_clone_copy, .catlg_hero_inner, .cat_clone_hero_inner, .dealer_hero_content, .about_clone_hero_content, .enquiry_hero_left', anim: 'fade-up', stagger: 0 },
            { selector: '.explore_category_header, .signature_header, .discover_header, .why_clone_header, .testi_clone_header, .dealer_dir_header, .series_grid_header', anim: 'fade-up', stagger: 0 },
            { selector: '.why_clone_media_col, .about_clone_content, .discover_text_col, .pd_gallery_col, .enquiry_left_col', anim: 'fade-left', stagger: 0 },
            { selector: '.about_clone_media_grid, .discover_media_col, .pd_info_col, .enquiry_form_card, .enquiry_hero_right', anim: 'fade-right', stagger: 0 },
            { selector: '.explore_category_card, .signature_card, .why_clone_card, .catlg_card, .cat_product_card, .series_card, .pd_spec_card, .pd_related_card, .about_clone_mvv_card, .contact_info_card, .about_strip_item, .footer_col', anim: 'fade-up', stagger: 60 },
            { selector: '.about_bottom_strip, .catlg_banner_strip, .pd_trust_strip, .pd_bottom_banner, .footer_subscribe_wrap', anim: 'zoom-in', stagger: 0 },
        ];

        const targets = [];
        animGroups.forEach((group) => {
            const nodes = Array.from(document.querySelectorAll(group.selector));
            nodes.forEach((el, index) => {
                if (el.closest('[hidden]') || el.hasAttribute('data-jisa-anim')) return;
                el.setAttribute('data-jisa-anim', group.anim);
                if (group.stagger > 0) {
                    const delay = (index % 6) * group.stagger;
                    el.style.transitionDelay = delay + 'ms';
                }
                targets.push(el);
            });
        });

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    el.classList.add('is-visible');
                    observer.unobserve(el);
                    // Clear transitionDelay after reveal so hover effects remain crisp and instant
                    setTimeout(() => {
                        el.style.transitionDelay = '';
                    }, 850);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -36px 0px',
        });

        targets.forEach((el) => revealObserver.observe(el));

        // Animated Number Count-Up for Statistics
        const statSelectors = '.about_stat_number, .about_exp_number, .about_strip_num, .about_clone_stat_num';
        const statNodes = Array.from(document.querySelectorAll(statSelectors));
        if (statNodes.length) {
            const countObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    observer.unobserve(el);
                    const original = el.textContent.trim();
                    const match = original.match(/^([\d,]+)(.*)$/);
                    if (!match) return;
                    const targetNum = parseInt(match[1].replace(/,/g, ''), 10);
                    const suffix = match[2] || '';
                    if (!targetNum || targetNum <= 1) return;

                    const duration = 1200;
                    const startTime = performance.now();
                    const useComma = match[1].includes(',');

                    const tick = (now) => {
                        const t = Math.min(1, (now - startTime) / duration);
                        const eased = 1 - Math.pow(1 - t, 3);
                        const currentVal = Math.round(eased * targetNum);
                        el.textContent = (useComma ? currentVal.toLocaleString('en-US') : String(currentVal)) + suffix;
                        if (t < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            el.textContent = original;
                        }
                    };
                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.35 });

            statNodes.forEach((el) => countObserver.observe(el));
        }
    }
});
