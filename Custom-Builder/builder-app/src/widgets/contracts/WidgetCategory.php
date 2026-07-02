<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Contracts;

/**
 * Supported widget categories.
 *
 * @package CustomBuilder
 */
enum WidgetCategory: string
{
    case BASIC = 'basic';
    case LAYOUT = 'layout';
    case MEDIA = 'media';
    case TYPOGRAPHY = 'typography';
    case GENERAL = 'general';
    case DESIGN = 'design';
    case THEME = 'theme';
    case WOOCOMMERCE = 'woocommerce';
    case DYNAMIC = 'dynamic';
    case FORMS = 'forms';
    case MARKETING = 'marketing';
    case ADVANCED = 'advanced';
}