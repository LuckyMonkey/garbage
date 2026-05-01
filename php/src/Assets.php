<?php
declare(strict_types=1);

namespace Demo;

final class Assets
{
    public static function scriptTag(bool $plainMode): string
    {
        if ($plainMode) {
            return '';
        }

        return '<script type="module" src="/assets/app.js"></script>';
    }
}

