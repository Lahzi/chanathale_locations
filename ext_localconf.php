<?php

declare(strict_types=1);

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

call_user_func(function ($extKey) {
    // Filter of the location search in the page URL (?radius=5&categories=2,3&location=4). Only the JavaScript reads
    // them, so they must not require a cHash (otherwise the reload ends in a 404).
    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] = array_values(array_unique(array_merge(
        $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] ?? [],
        ['radius', 'categories', 'location']
    )));

    $GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][1770126525] = [
        'nodeName' => 'googleMap',
        'priority' => 40,
        'class' => \Chanathale\ChanathaleLocations\Form\Element\GoogleMapFieldElement::class,
    ];

    $GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][1770126526] = [
        'nodeName' => 'coordinate',
        'priority' => 40,
        'class' => \Chanathale\ChanathaleLocations\Form\Element\CoordinateFieldElement::class,
    ];

    // Content element (CType) "chanathalelocations_pinsearch", registered in Configuration/TCA/Overrides/tt_content.php.
    // configurePlugin also adds the TypoScript tt_content.chanathalelocations_pinsearch = EXTBASEPLUGIN.
    ExtensionUtility::configurePlugin(
        'ChanathaleLocations',
        'pinsearch',
        [
            \Chanathale\ChanathaleLocations\Controller\LocationController::class => ['search']
        ],
        [
            \Chanathale\ChanathaleLocations\Controller\LocationController::class => ['search']
        ],
        ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
    );
}, 'chanathale_locations');