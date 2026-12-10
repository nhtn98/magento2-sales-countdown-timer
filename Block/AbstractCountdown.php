<?php
/**
 * Magemagic_SalesCountdown
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\SalesCountdown\Block;

use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

/**
 * Shared helpers for the countdown blocks (config access + date → epoch).
 */
abstract class AbstractCountdown extends Template
{
    protected const XML_PATH = 'magemagic_countdown/';

    public function __construct(
        Template\Context $context,
        protected readonly TimezoneInterface $timezone,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Master switch for the whole module.
     */
    public function isModuleEnabled(): bool
    {
        return $this->flag('general/enabled');
    }

    /**
     * Convert an admin / attribute date (in the store time zone) to a UTC epoch in milliseconds.
     */
    protected function toEpochMs(?string $datetime, bool $endOfDay = false): ?int
    {
        $datetime = $datetime !== null ? trim($datetime) : '';
        if ($datetime === '') {
            return null;
        }

        try {
            $tz = new \DateTimeZone($this->timezone->getConfigTimezone());
            $date = new \DateTime($datetime, $tz);
            if ($endOfDay) {
                $date->setTime(23, 59, 59);
            }

            return $date->getTimestamp() * 1000;
        } catch (\Exception $e) {
            return null;
        }
    }

    protected function nowMs(): int
    {
        return (int)(microtime(true) * 1000);
    }

    protected function flag(string $key): bool
    {
        return $this->_scopeConfig->isSetFlag(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }

    protected function value(string $key): string
    {
        return (string)$this->_scopeConfig->getValue(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }
}
