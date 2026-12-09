/**
 * Magemagic_SalesCountdown
 *
 * Vanilla countdown; no jQuery. Booted per element via data-mage-init.
 */
define([], function () {
    'use strict';

    return function (config, element) {
        if (!element || !config || !config.end) {
            return;
        }

        var end = Number(config.end),
            hideOnExpire = !!config.hideOnExpire,
            expiredMessage = config.expiredMessage || '',
            clock = element.querySelector('.mgcd__clock'),
            expired = element.querySelector('.mgcd__expired'),
            parts = {
                days: element.querySelector('[data-mgcd-part="days"]'),
                hours: element.querySelector('[data-mgcd-part="hours"]'),
                minutes: element.querySelector('[data-mgcd-part="minutes"]'),
                seconds: element.querySelector('[data-mgcd-part="seconds"]')
            },
            timer = null;

        function pad(n) {
            return (n < 10 ? '0' : '') + n;
        }

        function set(el, val) {
            if (el) {
                el.textContent = pad(val);
            }
        }

        function onExpire() {
            if (timer) {
                window.clearInterval(timer);
            }
            if (hideOnExpire) {
                element.style.display = 'none';
                return;
            }
            if (clock) {
                clock.style.display = 'none';
            }
            if (expired) {
                expired.textContent = expiredMessage;
                expired.style.display = '';
            }
        }

        function tick() {
            var diff = end - Date.now();

            if (diff <= 0) {
                onExpire();
                return;
            }

            set(parts.days, Math.floor(diff / 86400000));
            set(parts.hours, Math.floor((diff % 86400000) / 3600000));
            set(parts.minutes, Math.floor((diff % 3600000) / 60000));
            set(parts.seconds, Math.floor((diff % 60000) / 1000));
        }

        tick();
        timer = window.setInterval(tick, 1000);
    };
});
