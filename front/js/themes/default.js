(function (window) {
    'use strict';

    if (!window.Highcharts) {
        return;
    }

    var themeStyle = window.getComputedStyle(document.documentElement);

    window.Highcharts.setOptions({
        colors: [
            themeStyle.getPropertyValue('--dashboard-theme-accent').trim() || '#1f3b73',
            themeStyle.getPropertyValue('--dashboard-theme-chart-2').trim() || '#2f5d9b',
            themeStyle.getPropertyValue('--dashboard-theme-chart-3').trim() || '#5278aa',
            themeStyle.getPropertyValue('--dashboard-theme-chart-4').trim() || '#7393bb',
            themeStyle.getPropertyValue('--dashboard-theme-chart-5').trim() || '#3f6394',
            themeStyle.getPropertyValue('--dashboard-theme-chart-6').trim() || '#8da7c8',
            themeStyle.getPropertyValue('--dashboard-theme-chart-7').trim() || '#34527f',
            themeStyle.getPropertyValue('--dashboard-theme-chart-8').trim() || '#a9bdd6'
        ]
    });
}(window));
