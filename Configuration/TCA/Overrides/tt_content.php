<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

$lll = 'LLL:EXT:chanathale_locations/Resources/Private/Language/locallang_db.xlf:';

// Location search plugin as content element (CType "chanathalelocations_pinsearch")
$pluginSignature = ExtensionUtility::registerPlugin(
    'ChanathaleLocations',
    'pinsearch',
    $lll . 'tt_content.CType.chanathalelocations_pinsearch',
    'chanathale-locations-search',
    'default',
    $lll . 'tt_content.CType.chanathalelocations_pinsearch.description'
);

// Category whose radii and sub categories are offered in the search form
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'chanathale_search_category' => [
        'exclude' => true,
        'label' => $lll . 'tt_content.chanathale_search_category',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'foreign_table' => 'tx_chanathale_category',
            'foreign_table_where' => 'AND tx_chanathale_category.deleted = 0 AND tx_chanathale_category.hidden = 0 ORDER BY tx_chanathale_category.title ASC',
            'items' => [],
            'relationship' => 'manyToOne',
            'maxitems' => 1,
        ],
    ],
]);

$GLOBALS['TCA']['tt_content']['types'][$pluginSignature]['showitem'] =
    '--palette--;;general,header,chanathale_search_category,'
    . '--div--;core.form.tabs:language,--palette--;;language,'
    . '--div--;core.form.tabs:access,--palette--;;hidden,--palette--;;access,'
    . '--div--;core.form.tabs:notes,rowDescription,'
    . '--div--;core.form.tabs:extended';
