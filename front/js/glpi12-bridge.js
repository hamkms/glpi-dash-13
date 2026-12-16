(function (window, document) {
    'use strict';

    var localRoot = document.documentElement;
    var defaultThemeBridged = false;
    var tokens = [
        '--tblr-body-bg',
        '--tblr-bg-surface',
        '--tblr-bg-surface-secondary',
        '--tblr-bg-surface-tertiary',
        '--tblr-body-color',
        '--tblr-body-font-size',
        '--tblr-border-color',
        '--tblr-card-bg',
        '--tblr-card-cap-bg',
        '--tblr-border-radius',
        '--tblr-box-shadow',
        '--tblr-font-sans-serif',
        '--tblr-muted',
        '--tblr-primary-fg',
        '--tblr-primary-rgb',
        '--tblr-primary',
        '--tblr-secondary',
        '--tblr-secondary-bg',
        '--tblr-secondary-fg',
        '--glpi-dashboard-soft-border',
        '--glpi-fg-secondary',
        '--glpi-mainmenu-active-bg',
        '--glpi-mainmenu-bg',
        '--glpi-mainmenu-fg',
        '--glpi-palette-color-1',
        '--dashboard-theme-accent',
        '--dashboard-theme-accent-rgb',
        '--dashboard-theme-accent-hover',
        '--dashboard-theme-accent-soft',
        '--dashboard-theme-chart-2',
        '--dashboard-theme-chart-3',
        '--dashboard-theme-chart-4',
        '--dashboard-theme-chart-5',
        '--dashboard-theme-chart-6',
        '--dashboard-theme-chart-7',
        '--dashboard-theme-chart-8',
        '--dashboard-theme-chart-2',
        '--dashboard-theme-chart-3',
        '--dashboard-theme-chart-4',
        '--dashboard-theme-chart-5',
        '--dashboard-theme-chart-6',
        '--dashboard-theme-chart-7',
        '--dashboard-theme-chart-8',
        '--dashboard-chart-color-1',
        '--dashboard-chart-color-2',
        '--dashboard-chart-color-3',
        '--dashboard-chart-color-4',
        '--dashboard-chart-color-5',
        '--dashboard-chart-color-6',
        '--dashboard-chart-color-7',
        '--dashboard-chart-color-8'
    ];

    try {
        var ancestor = window.parent;
        while (ancestor !== window && ancestor !== ancestor.parent) {
            var ancestorRoot = ancestor.document.documentElement;
            var ancestorStyles = ancestor.getComputedStyle(ancestorRoot);
            var foundToken = false;

            tokens.forEach(function (token) {
                var value = ancestorStyles.getPropertyValue(token).trim();
                if (value) {
                    localRoot.style.setProperty(token, value);
                    foundToken = true;
                }
            });

            var defaultThemeLink = ancestor.document.querySelector('link[href*="style-default.css"]');
            if (defaultThemeLink && !defaultThemeBridged) {
                var themeLink = document.createElement('link');
                themeLink.rel = 'stylesheet';
                themeLink.href = defaultThemeLink.href;
                document.head.appendChild(themeLink);
                defaultThemeBridged = true;
                foundToken = true;
            }

            if (foundToken) {
                var theme = ancestorRoot.getAttribute('data-glpi-theme');
                if (theme) {
                    localRoot.setAttribute('data-glpi-theme', theme);
                }
                break;
            }
            ancestor = ancestor.parent;
        }
    } catch (error) {
        // The plugin may be opened directly; local GLPI classic fallbacks remain active.
    }
}(window, document));
