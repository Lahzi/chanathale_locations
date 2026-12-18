<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

$icons = [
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

// Icons of the location properties (TCA tx_chanathale_location_property.icon), see scripts/build-icon-sprite.mjs
$propertyIconPath = 'EXT:chanathale_locations/Resources/Public/Icons/Properties/';
foreach (glob(\TYPO3\CMS\Core\Utility\GeneralUtility::getFileAbsFileName($propertyIconPath) . '*.svg') ?: [] as $file) {
    $icons['chanathale-locations-property-' . basename($file, '.svg')] = [
        'provider' => SvgIconProvider::class,
        'source' => $propertyIconPath . basename($file),
    ];
}

return $icons;
