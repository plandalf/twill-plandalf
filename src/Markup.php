<?php

namespace Plandalf\Twill;

use InvalidArgumentException;

final class Markup
{
    public function __construct(private array $config)
    {
        $host = $config['host'] ?? null;
        if (! is_string($host) || strlen($host) > 253 || ! preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev\z/i', $host)) {
            throw new InvalidArgumentException('config/plandalf.php invalid host. Enter a subdomain like shop.plandalf.dev.');
        }
        if (! in_array($config['mode'] ?? null, ['live', 'test'], true)) {
            throw new InvalidArgumentException('config/plandalf.php invalid mode. Choose live or test.');
        }
        if (! is_bool($config['load_on_every_page'] ?? null)) {
            throw new InvalidArgumentException('config/plandalf.php invalid load_on_every_page. Choose true or false.');
        }
    }

    public static function slug(mixed $value, bool $timer = false): string
    {
        if (! is_string($value)) {
            return '';
        }
        $value = trim($value);
        if (! $timer && preg_match('~^https?://~i', $value) && filter_var($value, FILTER_VALIDATE_URL) && parse_url($value, PHP_URL_USER) === null) {
            $value = basename((string) parse_url($value, PHP_URL_PATH));
        }

        return preg_match('/\A[a-z0-9_-]+\z/i', $value) ? $value : '';
    }

    private static function escape(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function script(?string $nonce = null): string
    {
        return '<script async'.($nonce ? ' nonce="'.self::escape($nonce).'"' : '').' src="https://'.self::escape($this->config['host']).'/js/plandalf-sdk.js"></script>';
    }

    public function render(string $type, array $a): string
    {
        $timer = self::slug($a['timer'] ?? '', true);
        if ($type === 'timer') {
            if (! $timer) {
                return '';
            }
            $frame = $a['frame'] ?? 'inline';
            if (! in_array($frame, ['inline', 'bar', 'banner'], true)) {
                return '';
            }

            return '<div data-plandalf-promo="'.$timer.'" data-plandalf-frame="'.$frame.'"></div>';
        }
        $link = self::slug($a['link'] ?? null);
        if (! $link) {
            return '';
        }
        $mode = $a['mode'] ?? 'default';
        if ($mode === 'default' || $mode === '') {
            $mode = $this->config['mode'];
        }
        if (! in_array($mode, ['live', 'test'], true)) {
            return '';
        }
        if ($type === 'checkout') {
            return '<div data-plandalf-mount="'.$link.'" data-plandalf-mode="'.$mode.'" style="margin:1em 0;isolation:isolate;width:100%"></div>';
        }
        $label = $a['label'] ?? 'Buy now';
        $class = $a['css'] ?? 'plandalf-buy';
        $frame = $a['frame'] ?? 'modal';
        $size = $a['size'] ?? 'standard';
        $align = $a['align'] ?? 'left';
        if ($type !== 'buy' || ! is_string($label) || trim($label) === '' || ! is_string($class) || (! empty($a['timer']) && $timer === '') ||
        ! in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ||
        ! in_array($size, ['standard', 'compact', 'wide', 'fullscreen'], true) ||
        ! in_array($align, ['left', 'center', 'right'], true)) {
            return '';
        }
        $class = trim($class) ?: 'plandalf-buy';
        $style = $class === 'plandalf-buy' ? ' style="float:none;width:auto;background:#12645e;color:#fff;font:inherit;font-weight:600;border:0;border-radius:4px;padding:.7em 1.2em"' : '';

        return '<div style="margin:1em 0;text-align:'.$align.'"><button type="button" class="'.self::escape($class).'"'.$style.' data-plandalf-present="'.$link.'" data-plandalf-mode="'.$mode.'" data-plandalf-frame="'.$frame.'" data-plandalf-size="'.$size.'"'.($timer !== '' ? ' data-plandalf-apply-promo="'.$timer.'"' : '').'>'.self::escape($label).'</button></div>';
    }
}
