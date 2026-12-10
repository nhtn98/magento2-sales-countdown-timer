<?php
/**
 * Magemagic_SalesCountdown
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\SalesCountdown\Block\Product;

use Magemagic\SalesCountdown\Block\AbstractCountdown;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Registry;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Template;

/**
 * Sale timer on the product page; counts down to the product's special-price end date.
 */
class Timer extends AbstractCountdown
{
    public function __construct(
        Template\Context $context,
        TimezoneInterface $timezone,
        private readonly Registry $registry,
        array $data = []
    ) {
        parent::__construct($context, $timezone, $data);
    }

    public function getProduct(): ?ProductInterface
    {
        $product = $this->registry->registry('current_product');

        return $product instanceof ProductInterface ? $product : null;
    }

    /**
     * Show only when enabled and the current product has an active special price ending in the future.
     */
    public function isEnabled(): bool
    {
        if (!$this->isModuleEnabled() || !$this->flag('product_page/enabled')) {
            return false;
        }

        return $this->getEndTimestampMs() !== null;
    }

    /**
     * End of the special-price period as a UTC epoch (ms), or null when there is no active sale.
     */
    public function getEndTimestampMs(): ?int
    {
        $product = $this->getProduct();
        if (!$product) {
            return null;
        }

        $specialPrice = $product->getData('special_price');
        $specialTo = $product->getData('special_to_date');
        if ($specialPrice === null || $specialPrice === '' || !$specialTo) {
            return null;
        }

        $end = $this->toEpochMs((string)$specialTo, true);
        if ($end === null || $end <= $this->nowMs()) {
            return null;
        }

        return $end;
    }

    public function getLabel(): string
    {
        return $this->value('product_page/label');
    }

    public function getExpiredMessage(): string
    {
        return $this->value('product_page/expired_message');
    }

    /**
     * JSON consumed by the countdown JS component.
     */
    public function getJsonConfig(): string
    {
        return (string)json_encode([
            'Magemagic_SalesCountdown/js/countdown' => [
                'end' => $this->getEndTimestampMs(),
                'expiredMessage' => $this->getExpiredMessage(),
                'hideOnExpire' => true,
            ],
        ]);
    }
}
