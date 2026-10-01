/* Business Partner Live – global script */
(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Header: mobile menu + scrolled state */
    var header = document.getElementById('bp-header');
    var toggle = document.querySelector('.bp-menu-toggle');
    var nav = document.getElementById('bp-nav');

    var closeMenu = function () {
        if (nav && nav.classList.contains('is-open')) {
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    };

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.addEventListener('click', function (e) {
            if (e.target.closest('a')) {
                closeMenu();
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeMenu();
            }
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#bp-header')) {
                closeMenu();
            }
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 960) {
                closeMenu();
            }
        });
    }

    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 10);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* Join the last CTA band with the footer, even when a page builder adds space between them */
    var bplMerge = function () {
        var footer = document.querySelector('.site-footer');
        var bands = document.querySelectorAll('.cta-band');
        var band = bands[bands.length - 1];
        if (!footer || !band) {
            return;
        }
        footer.style.marginTop = '';
        band.classList.remove('bpl-merge');
        footer.classList.remove('bpl-merge');
        var gap = footer.getBoundingClientRect().top - band.getBoundingClientRect().bottom;
        if (gap < 0 || gap > 200) {
            return;
        }
        band.classList.add('bpl-merge');
        footer.classList.add('bpl-merge');
        gap = footer.getBoundingClientRect().top - band.getBoundingClientRect().bottom;
        if (gap > 0) {
            footer.style.marginTop = (parseFloat(getComputedStyle(footer).marginTop) - gap) + 'px';
        }
    };
    bplMerge();
    window.addEventListener('load', bplMerge);
    window.addEventListener('resize', bplMerge);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(bplMerge);
    }

    /* Scroll reveal */
    var targets = document.querySelectorAll('[data-reveal], [data-process], .hero-visual, .showcase-card, .section-panel');
    if (!('IntersectionObserver' in window) || reduce) {
        targets.forEach(function (el) { el.classList.add('is-in'); });
    } else {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        targets.forEach(function (el) { io.observe(el); });

        // Safety net: anything still hidden after 2.5s (e.g. printed or odd layouts) is shown.
        window.addEventListener('load', function () {
            setTimeout(function () {
                document.querySelectorAll('[data-reveal]:not(.is-in)').forEach(function (el) {
                    var r = el.getBoundingClientRect();
                    if (r.top < window.innerHeight) {
                        el.classList.add('is-in');
                    }
                });
            }, 2500);
        });
    }

    /* FAQ accordion */
    document.querySelectorAll('.faq-q').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.faq-item');
            var open = !item.classList.contains('is-open');
            item.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    /* Pricing tabs */
    document.querySelectorAll('.price-tabs').forEach(function (bar) {
        var tabs = bar.querySelectorAll('[role="tab"]');
        var select = function (tab) {
            tabs.forEach(function (t, i) {
                var on = t === tab;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.tabIndex = on ? 0 : -1;
                var panel = document.getElementById(t.getAttribute('aria-controls'));
                if (panel) {
                    panel.hidden = !on;
                    if (on) {
                        panel.querySelectorAll('[data-reveal]').forEach(function (el) { el.classList.add('is-in'); });
                    }
                }
                if (on) {
                    bar.classList.toggle('is-second', i === 1);
                }
            });
        };
        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () { select(tab); });
            tab.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    var next = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
                    select(next);
                    next.focus();
                }
            });
        });
    });

    /* Count-up numbers: <strong data-count="38">38</strong> */
    var counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window && !reduce) {
        var cio = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                var el = entry.target;
                var target = parseFloat(el.getAttribute('data-count')) || 0;
                var prefix = el.getAttribute('data-prefix') || '';
                var suffix = el.getAttribute('data-suffix') || '';
                var start = performance.now();
                var step = function (now) {
                    var p = Math.min((now - start) / 1600, 1);
                    var v = Math.round(target * (1 - Math.pow(1 - p, 4)));
                    el.textContent = prefix + v.toLocaleString() + suffix;
                    if (p < 1) {
                        requestAnimationFrame(step);
                    }
                };
                requestAnimationFrame(step);
                cio.unobserve(el);
            });
        }, { threshold: 0.6 });
        counters.forEach(function (el) { cio.observe(el); });
    }

    /* ---------- Light / dark mode toggle ---------- */
    var root = document.documentElement;
    var themeBtn = document.querySelector('.bp-theme-toggle');
    var syncThemeBtn = function () {
        if (!themeBtn) {
            return;
        }
        var dark = root.getAttribute('data-theme') === 'dark';
        themeBtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
        themeBtn.setAttribute('aria-label', themeBtn.getAttribute(dark ? 'data-label-light' : 'data-label-dark') || '');
    };
    syncThemeBtn();
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('bpl-theme', next); } catch (e) {}
            syncThemeBtn();
        });
    }
    // Follow the device setting until the visitor picks a mode.
    if (window.matchMedia) {
        var mq = window.matchMedia('(prefers-color-scheme: dark)');
        var onMq = function (e) {
            var saved = null;
            try { saved = localStorage.getItem('bpl-theme'); } catch (err) {}
            if (!saved) {
                root.setAttribute('data-theme', e.matches ? 'dark' : 'light');
                syncThemeBtn();
            }
        };
        if (mq.addEventListener) { mq.addEventListener('change', onMq); } else if (mq.addListener) { mq.addListener(onMq); }
    }

    /* ---------- Page-to-page transition ---------- */
    var loader = document.querySelector('.bp-loader');
    var reveal = function () {
        if (!root.classList.contains('bp-entering')) {
            return;
        }
        requestAnimationFrame(function () {
            root.classList.add('bp-entered');
            root.classList.remove('bp-entering');
            setTimeout(function () { root.classList.remove('bp-entered'); }, 900);
        });
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', reveal);
    } else {
        reveal();
    }
    setTimeout(reveal, 1500); // never keep the page covered
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            root.classList.remove('bp-leaving', 'bp-entering', 'bp-entered');
        }
    });

    if (loader && !reduce) {
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            var a = e.target.closest && e.target.closest('a[href]');
            if (!a || a.target && a.target !== '_self' || a.hasAttribute('download') || a.closest('#wpadminbar, .elementor-editor-active')) {
                return;
            }
            var url;
            try { url = new URL(a.href, location.href); } catch (err) { return; }
            if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) {
                return;
            }
            if (url.pathname === location.pathname && url.search === location.search) {
                return; // same page / #anchor
            }
            if (/\/wp-(admin|login)|\.(pdf|zip|jpe?g|png|gif|webp|svg|mp4|docx?|xlsx?)$/i.test(url.pathname)) {
                return;
            }
            e.preventDefault();
            try { sessionStorage.setItem('bpl-nav', '1'); } catch (err) {}
            root.classList.add('bp-leaving');
            setTimeout(function () { location.href = url.href; }, 520);
        });
    }

    /* ---------- Mouse: spotlight, tilt, magnetic buttons (mouse only) ---------- */
    var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (fine && !reduce) {
        var cards = document.querySelectorAll('.card, .plan, .bento-tile, .ind-role, .ind-build, .ind-pain, .niche, .role-card, .way, .ind-day, .faq-item, .stats-band div');
        cards.forEach(function (card) {
            if (getComputedStyle(card).position === 'static') {
                card.style.position = 'relative';
            }
            card.classList.add('bp-spot');
            var tilt = !card.closest('.faq-list') && card.offsetWidth < 620;
            if (tilt) {
                card.classList.add('bp-tilt');
            }
            var raf = null;
            var ev = null;
            var apply = function () {
                raf = null;
                var r = card.getBoundingClientRect();
                var x = (ev.clientX - r.left) / r.width;
                var y = (ev.clientY - r.top) / r.height;
                card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
                card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
                if (tilt) {
                    card.classList.add('is-tilting');
                    card.style.transform = 'perspective(900px) rotateX(' + ((0.5 - y) * 5).toFixed(2) + 'deg) rotateY(' + ((x - 0.5) * 6).toFixed(2) + 'deg) translateY(-4px)';
                }
            };
            card.addEventListener('mousemove', function (e) {
                ev = e;
                if (!raf) { raf = requestAnimationFrame(apply); }
            });
            card.addEventListener('mouseleave', function () {
                if (raf) { cancelAnimationFrame(raf); raf = null; }
                card.classList.remove('is-tilting');
                card.style.transform = '';
            });
        });

        document.querySelectorAll('.btn-accent, .bp-header-cta').forEach(function (btn) {
            btn.classList.add('bp-magnet');
            btn.addEventListener('mousemove', function (e) {
                var r = btn.getBoundingClientRect();
                var x = e.clientX - (r.left + r.width / 2);
                var y = e.clientY - (r.top + r.height / 2);
                btn.style.transform = 'translate(' + (x * 0.18).toFixed(1) + 'px,' + (y * 0.28 - 2).toFixed(1) + 'px)';
            });
            btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
        });

        // Page hero glow follows the cursor a little.
        document.querySelectorAll('.page-hero').forEach(function (hero) {
            var glow = hero.querySelector('.glow-arc');
            if (!glow) { return; }
            var pr = null;
            var px = 0;
            hero.addEventListener('mousemove', function (e) {
                var r = hero.getBoundingClientRect();
                px = (e.clientX - r.left) / r.width - 0.5;
                if (!pr) {
                    pr = requestAnimationFrame(function () {
                        pr = null;
                        glow.style.translate = (px * 80).toFixed(1) + 'px 0';
                    });
                }
            });
            hero.addEventListener('mouseleave', function () { glow.style.translate = ''; });
        });
    }

    /* ---------- Touch / no mouse: gentle scroll-linked depth instead ---------- */
    if (!fine && !reduce) {
        var depth = document.querySelectorAll('.hero-glow, .page-hero .glow-arc, .hero-visual .board');
        if (depth.length) {
            var ticking = false;
            var onScrollDepth = function () {
                ticking = false;
                var y = Math.min(window.scrollY, 900);
                depth.forEach(function (el) {
                    var k = el.classList.contains('board') ? -0.04 : 0.18;
                    el.style.translate = '0 ' + (y * k).toFixed(1) + 'px';
                });
            };
            window.addEventListener('scroll', function () {
                if (!ticking) { ticking = true; requestAnimationFrame(onScrollDepth); }
            }, { passive: true });
        }
    }

    /* ---------- Cursor highlight (mouse) + click / tap ripple ---------- */
    if (!reduce) {
        if (fine) {
            var ring = document.createElement('div');
            var dot = document.createElement('div');
            ring.className = 'bp-cursor';
            dot.className = 'bp-cursor-dot';
            ring.setAttribute('aria-hidden', 'true');
            dot.setAttribute('aria-hidden', 'true');
            document.body.appendChild(ring);
            document.body.appendChild(dot);
            root.classList.add('bp-cursor-hide');

            var mx = -100, my = -100, rx = -100, ry = -100, loop = null;
            var step = function () {
                rx += (mx - rx) * 0.2;
                ry += (my - ry) * 0.2;
                ring.style.transform = 'translate3d(' + rx.toFixed(1) + 'px,' + ry.toFixed(1) + 'px,0) scale(var(--s))';
                if (Math.abs(mx - rx) > 0.2 || Math.abs(my - ry) > 0.2) {
                    loop = requestAnimationFrame(step);
                } else {
                    loop = null;
                }
            };
            var hoverSel = 'a, button, [role="tab"], .btn, label, select, summary, .faq-q';
            var textSel = 'input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]), textarea, [contenteditable="true"]';

            document.addEventListener('mousemove', function (e) {
                mx = e.clientX;
                my = e.clientY;
                dot.style.transform = 'translate3d(' + mx + 'px,' + my + 'px,0)';
                root.classList.add('bp-cursor-on');
                if (!loop) { loop = requestAnimationFrame(step); }
            }, { passive: true });
            document.addEventListener('mouseover', function (e) {
                var t = e.target;
                ring.classList.toggle('is-text', !!(t.closest && t.closest(textSel)));
                ring.classList.toggle('is-hover', !!(t.closest && t.closest(hoverSel)) && !ring.classList.contains('is-text'));
            });
            document.addEventListener('mouseleave', function () { root.classList.remove('bp-cursor-on'); });
            document.documentElement.addEventListener('mouseleave', function () { root.classList.remove('bp-cursor-on'); });
            document.addEventListener('mousedown', function () { ring.classList.add('is-down'); });
            document.addEventListener('mouseup', function () { ring.classList.remove('is-down'); });
            // Hide over embedded frames (video, calendar) where we cannot follow the mouse.
            document.querySelectorAll('iframe').forEach(function (f) {
                f.addEventListener('mouseenter', function () { root.classList.remove('bp-cursor-on'); });
            });
        }

        document.addEventListener('pointerdown', function (e) {
            if (e.button && e.button !== 0) {
                return;
            }
            var c = document.createElement('span');
            c.className = 'bp-click';
            c.setAttribute('aria-hidden', 'true');
            c.style.left = e.clientX + 'px';
            c.style.top = e.clientY + 'px';
            document.body.appendChild(c);
            setTimeout(function () { c.remove(); }, 650);
        }, { passive: true });
    }
})();
