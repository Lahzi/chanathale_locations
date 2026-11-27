<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'chanathale-locations-search' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:chanathale_locations/Resources/Public/Icons/content-search.svg',
    ],
    'chanathale-locations-location' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:chanathale_locations/Resources/Public/Icons/record-location.svg',
    ],
    'chanathale-locations-category' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:chanathale_locations/Resources/Public/Icons/record-category.svg',
    ],
    'chanathale-locations-subcategory' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:chanathale_locations/Resources/Public/Icons/record-subcategory.svg',
    ],
    'chanathale-locations-radius' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:chanathale_locations/Resources/Public/Icons/record-radius.svg',
    ],
];
