(function (window, document) {
    'use strict';

    if (!window.echarts) {
        return;
    }

    var FIXED_PALETTES = {
        'dark-unica': ['#2b908f', '#90ee7e', '#f45b5b', '#7798BF', '#aaeeee', '#ff0066', '#eeaaee', '#55BF3B', '#DF5353', '#7798BF', '#aaeeee'],
        'grid-light': ['#7cb5ec', '#f7a35c', '#90ee7e', '#7798BF', '#aaeeee', '#ff0066', '#eeaaee', '#55BF3B', '#DF5353', '#7798BF', '#aaeeee'],
        'gray': ['#DDDF0D', '#7798BF', '#55BF3B', '#DF5353', '#aaeeee', '#ff0066', '#eeaaee', '#55BF3B', '#DF5353', '#7798BF', '#aaeeee'],
        'sand-signika': ['#f45b5b', '#8085e9', '#8d4654', '#7798BF', '#aaeeee', '#ff0066', '#eeaaee', '#55BF3B', '#DF5353', '#7798BF', '#aaeeee']
    };

    var DEFAULT_FALLBACK = ['#1f3b73', '#2f5d9b', '#5278aa', '#7393bb', '#3f6394', '#8da7c8', '#34527f', '#a9bdd6'];

    var DEFAULT_CSS_VARS = [
        '--dashboard-theme-accent',
        '--dashboard-theme-chart-2',
        '--dashboard-theme-chart-3',
        '--dashboard-theme-chart-4',
        '--dashboard-theme-chart-5',
        '--dashboard-theme-chart-6',
        '--dashboard-theme-chart-7',
        '--dashboard-theme-chart-8'
    ];

    var instances = [];
    var resizeHandler = null;

    function cssVar(name, fallback) {
        var style = window.getComputedStyle(document.documentElement);
        var value = style.getPropertyValue(name);
        value = value ? value.replace(/^\s+|\s+$/g, '') : '';
        return value || fallback;
    }

    function activeTheme() {
        var scripts = document.getElementsByTagName('script');
        var theme = 'default';
        for (var i = 0; i < scripts.length; i++) {
            var src = scripts[i].src || '';
            var match = src.match(/themes\/([A-Za-z0-9_-]+)\.js/i);
            if (match) {
                theme = match[1];
            }
        }
        return theme;
    }

    function palette() {
        var override = window.dashboardPalette;
        if (override && Object.prototype.toString.call(override) === '[object Array]' && override.length) {
            return override;
        }

        var theme = activeTheme();
        if (FIXED_PALETTES[theme]) {
            return FIXED_PALETTES[theme];
        }
        var colors = [];
        for (var i = 0; i < DEFAULT_CSS_VARS.length; i++) {
            colors.push(cssVar(DEFAULT_CSS_VARS[i], DEFAULT_FALLBACK[i] || DEFAULT_FALLBACK[DEFAULT_FALLBACK.length - 1]));
        }
        return colors;
    }

    function resolveElement(id) {
        if (!id) {
            return null;
        }
        if (typeof id === 'string') {
            var selector = id.charAt(0) === '#' ? id : '#' + id;
            return document.querySelector(selector);
        }
        return id;
    }

    function pointHasPositive(point) {
        if (typeof point === 'number') {
            return point > 0;
        }
        if (!point || typeof point !== 'object') {
            return false;
        }
        if (Array.isArray(point)) {
            for (var i = 0; i < point.length; i++) {
                if (pointHasPositive(point[i])) {
                    return true;
                }
            }
            return false;
        }
        if (point.value !== undefined) {
            return pointHasPositive(point.value);
        }
        return false;
    }

    function hasData(option) {
        var series = option && option.series;
        if (!series || !series.length) {
            return false;
        }
        for (var s = 0; s < series.length; s++) {
            var data = series[s] && series[s].data;
            if (!data || !data.length) {
                continue;
            }
            for (var i = 0; i < data.length; i++) {
                if (pointHasPositive(data[i])) {
                    return true;
                }
            }
        }
        return false;
    }

    function baseOption(option) {
        var full = {
            color: palette(),
            backgroundColor: 'transparent',
            textStyle: {
                fontFamily: cssVar('--tblr-font-sans-serif', 'system-ui, -apple-system, "Segoe UI", sans-serif')
            },
            tooltip: {
                confine: true,
                backgroundColor: '#ffffff',
                borderColor: cssVar('--dashboard-border', '#dce1e7'),
                textStyle: {
                    color: cssVar('--dashboard-text', '#252b36')
                }
            },
            legend: {
                textStyle: {
                    color: cssVar('--dashboard-text', '#252b36')
                }
            }
        };

        var title = option.title;
        if (title && typeof title === 'object') {
            full.title = {
                left: 'center',
                top: 8,
                textStyle: {
                    color: cssVar('--dashboard-text', '#252b36'),
                    fontSize: 14,
                    fontWeight: 600
                }
            };
            if (typeof title.text === 'string') {
                full.title.text = title.text;
            }
        }

        for (var key in option) {
            if (Object.prototype.hasOwnProperty.call(option, key) && key !== 'title') {
                if (key === 'legend' && option[key] && typeof option[key] === 'object'
                        && full.legend && typeof full.legend === 'object') {
                    for (var legendKey in option[key]) {
                        if (Object.prototype.hasOwnProperty.call(option[key], legendKey)) {
                            full.legend[legendKey] = option[key][legendKey];
                        }
                    }
                } else if (key === 'tooltip' && option[key] && typeof option[key] === 'object'
                        && full.tooltip && typeof full.tooltip === 'object') {
                    for (var tooltipKey in option[key]) {
                        if (Object.prototype.hasOwnProperty.call(option[key], tooltipKey)) {
                            full.tooltip[tooltipKey] = option[key][tooltipKey];
                        }
                    }
                } else {
                    full[key] = option[key];
                }
            }
        }

        return full;
    }

    function noDataOption() {
        return {
            graphic: {
                elements: [
                    {
                        type: 'text',
                        left: 'center',
                        top: 'middle',
                        style: {
                            text: 'No data to display',
                            fill: cssVar('--dashboard-muted', '#687385'),
                            fontSize: 14
                        }
                    }
                ]
            }
        };
    }

    function handleResize() {
        for (var i = 0; i < instances.length; i++) {
            instances[i].resize();
        }
    }

    function bindResize() {
        if (resizeHandler) {
            return;
        }
        resizeHandler = function () {
            window.setTimeout(handleResize, 100);
        };
        window.addEventListener('resize', resizeHandler);
    }

    window.dashboardChart = function (id, option, opts) {
        var el = resolveElement(id);
        if (!el || !option) {
            return null;
        }

        opts = opts || {};

        el.setAttribute('data-dashboard-chart', '1');

        if (opts.height) {
            el.style.height = opts.height + 'px';
        }

        var chart = window.echarts.getInstanceByDom(el);
        if (!chart) {
            chart = window.echarts.init(el);
        }

        var merged = baseOption(option);
        if (!hasData(option)) {
            merged.graphic = noDataOption().graphic;
        }

        chart.setOption(merged, true);

        if (instances.indexOf(chart) === -1) {
            instances.push(chart);
        }
        bindResize();

        return chart;
    };
}(window, document));