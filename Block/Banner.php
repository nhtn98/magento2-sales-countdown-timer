<?php
/**
 * Magemagic_SalesCountdown
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\SalesCountdown\Block;

/**
 * Site-wide promo countdown banner.
 */
class Banner extends AbstractCountdown
{
    /**
     * Render only when enabled, with a valid end date, and not already hidden after expiry.
     */
    public function isEnabled(): bool
    {
        if (!$this->isModuleEnabled() || !$this->flag('banner/enabled')) {
            return false;
        }

        $end = $this->getEndTimestampMs();
        if ($end === null) {
            return false;
        }

        if ($end <= $this->nowMs() && $this->isHideOnExpire()) {
            return false;
        }

        return true;
    }

    public function getTitle(): string
    {
        return $this->value('banner/title');
    }

    public function getEndTimestampMs(): ?int
    {
        return $this->toEpochMs($this->value('banner/end_date'));
    }

    public function getLinkText(): string
    {
        return $this->value('banner/link_text');
    }

    public function getLinkUrl(): string
    {
        $url = trim($this->value('banner/link_url'));
        if ($url === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        return $this->_storeManager->getStore()->getBaseUrl() . ltrim($url, '/');
    }

    public function getExpiredMessage(): string
    {
        return $this->value('banner/expired_message');
    }

    public function isHideOnExpire(): bool
    {
        return $this->flag('banner/hide_on_expire');
    }

    public function getBackgroundColor(): string
    {
        $color = trim($this->value('banner/background_color'));

        return $color !== '' ? $color : '#d32f2f';
    }

    public function getTextColor(): string
    {
        $color = trim($this->value('banner/text_color'));

        return $color !== '' ? $color : '#ffffff';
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
                'hideOnExpire' => $this->isHideOnExpire(),
            ],
        ]);
    }
}
