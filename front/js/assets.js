(function (document, window) {
    'use strict';

    var sections = ['computers', 'monitors', 'printers', 'net', 'phone', 'peripheral', 'soft', 'cart', 'consum', 'global'];
    var currentScript = document.currentScript;
    var scriptNonce = currentScript ? currentScript.nonce : '';

    function loadSection(section, container) {
        if (!container || container.dataset.loaded === 'true' || container.dataset.loading === 'true') {
            return;
        }

        container.dataset.loading = 'true';
        container.textContent = document.documentElement.dataset.assetLoadingMessage || 'Loading...';

        window.fetch('assets.php?section=' + encodeURIComponent(section) + '&_=' + Date.now(), {
            credentials: 'same-origin'
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.text();
            })
            .then(function (html) {
                container.innerHTML = html;
                container.querySelectorAll('script').forEach(function (source) {
                    var script = document.createElement('script');
                    Array.prototype.forEach.call(source.attributes, function (attribute) {
                        script.setAttribute(attribute.name, attribute.value);
                    });
                    if (scriptNonce && !script.nonce) {
                        script.nonce = scriptNonce;
                    }
                    script.textContent = source.textContent;
                    source.replaceWith(script);
                });
                container.dataset.loaded = 'true';
            })
            .catch(function () {
                container.dataset.loading = 'false';
                container.textContent = document.documentElement.dataset.assetErrorMessage || 'Unable to load this section';
            })
            .finally(function () {
                container.dataset.loading = 'false';
            });
    }

    document.addEventListener('click', function (event) {
        var path = typeof event.composedPath === 'function' ? event.composedPath() : [event.target];
        var trigger = null;
        for (var i = 0; i < path.length; i++) {
            if (path[i] && path[i].getAttribute && path[i].hasAttribute('data-asset-section')) {
                trigger = path[i];
                break;
            }
        }
        if (!trigger) {
            return;
        }

        var section = trigger.getAttribute('data-asset-section');
        if (sections.indexOf(section) === -1) {
            return;
        }

        event.preventDefault();
        sections.forEach(function (id) {
            var element = document.getElementById(id);
            if (element) {
                element.style.display = id === section ? 'block' : 'none';
            }
        });

        var container = document.querySelector('#' + section + ' .asset-section-content');
        if (container) {
            loadSection(section, container);
        }
    }, true);
}(document, window));
