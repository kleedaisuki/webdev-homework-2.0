/**
 * 用途：「非FA 世界杯」公开内页轻量交互引擎：
 *      1. 首屏十字准星随鼠标邻近点亮旋转
 *      2. 滚动渐显 (.in-reveal)
 *      3. 横向数据条平滑展开 ([data-bar-width])
 *      4. SVG 环形图/柱状图悬停聚焦提示
 * 作者：星河工坊
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body || !body.classList.contains('page-inner-2026')) {
        return;
    }

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. 内页 Hero 十字准星邻近点亮 */
    var hero = document.querySelector('.in-hero');
    var crosshairs = document.querySelectorAll('.in-hero .ch');
    if (hero && crosshairs.length > 0 && !prefersReduced) {
        hero.addEventListener('mousemove', function (e) {
            crosshairs.forEach(function (ch) {
                var r = ch.getBoundingClientRect();
                var dx = e.clientX - (r.left + r.width / 2);
                var dy = e.clientY - (r.top + r.height / 2);
                ch.classList.toggle('is-lit', dx * dx + dy * dy < 28000);
            });
        });
        hero.addEventListener('mouseleave', function () {
            crosshairs.forEach(function (ch) {
                ch.classList.remove('is-lit');
            });
        });
    }

    /* 2. 滚动显现 + 横向柱条展开 */
    var reveals = document.querySelectorAll('.in-reveal');
    var bars = document.querySelectorAll('[data-bar-width]');

    function showAll() {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        bars.forEach(function (bar) {
            bar.style.width = bar.getAttribute('data-bar-width');
        });
    }

    if (prefersReduced || !('IntersectionObserver' in window)) {
        showAll();
    } else {
        var revealObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        reveals.forEach(function (el) { revealObs.observe(el); });

        var barObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var w = entry.target.getAttribute('data-bar-width');
                    if (w) entry.target.style.width = w;
                    barObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        bars.forEach(function (bar) { barObs.observe(bar); });
    }

    /* 3. SVG 环形图分段与图例联动高亮 */
    var donutLinks = document.querySelectorAll('[data-donut-index]');
    donutLinks.forEach(function (el) {
        el.addEventListener('mouseenter', function () {
            var idx = el.getAttribute('data-donut-index');
            donutLinks.forEach(function (item) {
                item.classList.toggle('is-dim', item.getAttribute('data-donut-index') !== idx);
            });
        });
        el.addEventListener('mouseleave', function () {
            donutLinks.forEach(function (item) {
                item.classList.remove('is-dim');
            });
        });
    });
})();
