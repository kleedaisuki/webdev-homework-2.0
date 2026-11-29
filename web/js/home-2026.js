/**
 * 用途：「非FA 世界杯」首页交互动效引擎 v2.1：
 *      1. 首屏官方 4 色每 7 秒自动轮换 + 手动切换（悬停或点击后暂停自动轮换）
 *      2. 首屏鼠标分层微视差 + 十字准星点亮旋转 + 向下滚动视差
 *      3. 滚动全页 2026 高饱和多色主题平滑切换 + 放大版 00–05 进度轨联动
 *      4. 滚动显现、直角数据条平滑展开与复古数字递增动画
 * 作者：星河工坊
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('page-home-2026')) {
        return;
    }

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. 首屏官方 2026 四色手动 + 自动平滑轮换 */
    var palettes = ['cobalt', 'emerald', 'crimson', 'violet'];
    var paletteButtons = Array.prototype.slice.call(document.querySelectorAll('[data-set-hero]'));
    var switcher = document.querySelector('.ed-palette-switcher');
    var autoCyclePaused = false;
    var autoTimer = null;

    function setHeroPalette(palette) {
        if (!palette) return;
        body.setAttribute('data-hero-palette', palette);
        paletteButtons.forEach(function (b) {
            b.classList.toggle('is-current', b.getAttribute('data-set-hero') === palette);
        });
    }

    paletteButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            autoCyclePaused = true;
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
            setHeroPalette(btn.getAttribute('data-set-hero'));
        });
    });

    if (switcher && !prefersReduced) {
        switcher.addEventListener('mouseenter', function () { autoCyclePaused = true; });
        switcher.addEventListener('mouseleave', function () {
            if (autoTimer) autoCyclePaused = false;
        });
        autoTimer = window.setInterval(function () {
            if (autoCyclePaused || window.scrollY > window.innerHeight * 0.7) return;
            var current = body.getAttribute('data-hero-palette') || palettes[0];
            var nextIdx = (palettes.indexOf(current) + 1) % palettes.length;
            setHeroPalette(palettes[nextIdx]);
        }, 7000);
    }

    /* 2. 首屏鼠标分层微视差 + 邻近十字准星响应 */
    var hero = document.querySelector('.ed-hero');
    var parallaxItems = document.querySelectorAll('[data-parallax-depth]');
    var crosshairs = document.querySelectorAll('[data-crosshair-field] .ch');

    if (hero && !prefersReduced) {
        var targetX = 0;
        var targetY = 0;
        var curX = 0;
        var curY = 0;
        var rafId = null;

        function tick() {
            curX += (targetX - curX) * 0.08;
            curY += (targetY - curY) * 0.08;
            parallaxItems.forEach(function (el) {
                var depth = parseFloat(el.getAttribute('data-parallax-depth')) || 10;
                el.style.transform = 'translate3d(' + (curX * depth).toFixed(2) + 'px,' + (curY * depth).toFixed(2) + 'px,0)';
            });
            if (Math.abs(targetX - curX) > 0.002 || Math.abs(targetY - curY) > 0.002) {
                rafId = window.requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        }

        hero.addEventListener('mousemove', function (e) {
            var rect = hero.getBoundingClientRect();
            targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 1.4;
            targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 1.4;
            if (!rafId) {
                rafId = window.requestAnimationFrame(tick);
            }

            crosshairs.forEach(function (ch) {
                var cr = ch.getBoundingClientRect();
                var dx = e.clientX - (cr.left + cr.width / 2);
                var dy = e.clientY - (cr.top + cr.height / 2);
                ch.classList.toggle('is-lit', dx * dx + dy * dy < 34000);
            });
        });

        hero.addEventListener('mouseleave', function () {
            targetX = 0;
            targetY = 0;
            if (!rafId) {
                rafId = window.requestAnimationFrame(tick);
            }
            crosshairs.forEach(function (ch) {
                ch.classList.remove('is-lit');
            });
        });
    }

    /* 3. 滚动全页主题色切换 + 首屏滚动视差 + 右侧进度轨联动 */
    var chapters = Array.prototype.slice.call(document.querySelectorAll('[data-theme-trigger]'));
    var railLinks = document.querySelectorAll('.ed-rail a[data-rail]');

    function applyTheme(themeName) {
        if (!themeName) return;
        if (body.getAttribute('data-scroll-theme') !== themeName) {
            body.setAttribute('data-scroll-theme', themeName);
        }
        railLinks.forEach(function (link) {
            link.classList.toggle('is-active', link.getAttribute('data-rail') === themeName);
        });
    }

    function updateThemeAndScroll() {
        if (hero && !prefersReduced) {
            var ratio = Math.min(Math.max(window.scrollY / Math.max(hero.offsetHeight, 1), 0), 1);
            hero.style.setProperty('--hero-scroll', ratio.toFixed(4));
        }

        var doc = document.documentElement;
        var nearBottom = (window.innerHeight + window.scrollY) >= (doc.scrollHeight - 48);
        if (nearBottom && chapters.length > 0) {
            applyTheme(chapters[chapters.length - 1].getAttribute('data-theme-trigger'));
            return;
        }
        var pivot = window.innerHeight * 0.48;
        var active = chapters[0] ? chapters[0].getAttribute('data-theme-trigger') : 'hero';
        for (var i = 0; i < chapters.length; i++) {
            var rect = chapters[i].getBoundingClientRect();
            if (rect.top <= pivot) {
                active = chapters[i].getAttribute('data-theme-trigger');
            }
        }
        applyTheme(active);
    }

    window.addEventListener('scroll', updateThemeAndScroll, { passive: true });
    window.addEventListener('resize', updateThemeAndScroll, { passive: true });
    updateThemeAndScroll();

    /* 4. 滚动显现 + 直角数据条平滑展开 */
    var reveals = document.querySelectorAll('.ed-reveal');
    var bars = document.querySelectorAll('[data-bar-width]');

    function revealAllFallback() {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        bars.forEach(function (bar) { bar.style.width = bar.getAttribute('data-bar-width'); });
    }

    if (prefersReduced || !('IntersectionObserver' in window)) {
        revealAllFallback();
    } else {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        reveals.forEach(function (el) { revealObserver.observe(el); });

        var barObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var width = entry.target.getAttribute('data-bar-width');
                    if (width) entry.target.style.width = width;
                    barObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        bars.forEach(function (bar) { barObserver.observe(bar); });
    }

    /* 5. 首屏虚线标尺 KPI 数字平滑计数 */
    var counters = document.querySelectorAll('.ed-counter[data-count]');
    if (!prefersReduced) {
        counters.forEach(function (el) {
            var end = parseInt(el.getAttribute('data-count'), 10);
            if (!end || end <= 0) return;
            var startTime = null;
            var duration = 900;
            function step(ts) {
                if (!startTime) startTime = ts;
                var progress = Math.min((ts - startTime) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = String(Math.round(end * eased));
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = String(end);
                }
            }
            window.requestAnimationFrame(step);
        });
    }
})();
