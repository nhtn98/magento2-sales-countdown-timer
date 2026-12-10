# Magemagic Sales Countdown Timer for Magento 2

Add urgency to your store with countdown timers — a **site-wide promo banner** and an
**automatic sale timer on product pages** that counts down to each product's special-price
end date.

![Magento](https://img.shields.io/badge/Magento-2.4.x-orange)
![PHP](https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-blue)
![License](https://img.shields.io/badge/license-Proprietary-blue)

## Features

- ⏳ **Site-wide promo banner** — a countdown bar at the top of every page to an end date
  you set, with a title, call-to-action link and custom colors
- 🏷️ **Product page sale timer** — shown automatically on any product with a special price,
  counting down to its `special_to_date`; no per-product setup
- 🌍 **Time-zone correct** — the end date is read in the store's configured time zone and
  compared against the shopper's clock as an absolute instant
- 🙈 **Expiry handling** — show an "expired" message or hide the banner once time runs out
- ⚙️ Store-view scoped admin config; output escaped via Magento's `Escaper`
- 🪶 **No dependencies** — a tiny vanilla-JS countdown (no jQuery), CSS only

## Requirements

| | |
|---|---|
| Magento | 2.4.x (Open Source / Adobe Commerce) |
| PHP | 8.1, 8.2 or 8.3 |

## Installation

### Option A — Composer

```bash
composer require magemagic/module-sales-countdown-timer
bin/magento module:enable Magemagic_SalesCountdown
bin/magento setup:upgrade
bin/magento setup:static-content:deploy -f   # production mode only
bin/magento cache:flush
```

### Option B — Manual

1. Copy the module into `app/code/Magemagic/SalesCountdown`.
2. Run:

```bash
bin/magento module:enable Magemagic_SalesCountdown
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

**Admin → Stores → Configuration → Magemagic → Sales Countdown Timer**

### General

| Setting | Notes |
|---|---|
| Enable Countdown Timer | Master on/off switch |

### Promo Banner (site-wide)

| Setting | Notes |
|---|---|
| Enable Banner | Show the top-of-page countdown bar |
| Title | Text before the clock, e.g. *Flash Sale ends in* |
| End Date | `YYYY-MM-DD HH:MM:SS` in the store time zone |
| Link Text / Link URL | Optional call-to-action button (relative or absolute URL) |
| Expired Message | Shown when the countdown reaches zero |
| Hide Banner When Expired | Remove the bar after the end date instead of showing the message |
| Background / Text Color | Any CSS color |

### Product Page Sale Timer

| Setting | Notes |
|---|---|
| Enable on Product Pages | Show the timer on product pages |
| Label | Text before the clock, e.g. *Hurry! Sale ends in* |
| Expired Message | Shown if the sale ends while the page is open |

The product timer appears **only** when the product has a special price **and** a
`special_to_date` in the future, so it stays in sync with your real catalog pricing.

## How it works

- Blocks convert the configured / attribute date (in the store time zone) to an absolute
  UTC epoch and pass it to the frontend via `data-mage-init`.
- `view/frontend/web/js/countdown.js` updates the Days / Hrs / Min / Sec values every second
  and, on expiry, either hides the element or shows the expired message.
- The banner renders in the `after.body.start` container; the product timer renders in
  `product.info.main`, right after the price.

## License

[Proprietary](LICENSE) — free to download and use under the Magemagic License Agreement; redistribution is not permitted.
