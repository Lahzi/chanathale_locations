<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\GeneralUtility;

$lll = 'LLL:EXT:chanathale_locations/Resources/Private/Language/locallang_db.xlf:';

// Selectable icons: one SVG per icon in Resources/Public/Icons/Properties (written by "npm run icons" in
// Build/chanathale_locations, scripts/build-icon-sprite.mjs), the same ids are symbols of Icons/sprite.svg.
// Backend icons "chanathale-locations-property-<id>" are registered in Configuration/Icons.php.
$iconItems = [];
foreach (glob(GeneralUtility::getFileAbsFileName('EXT:chanathale_locations/Resources/Public/Icons/Properties/') . '*.svg') ?: [] as $file) {
    $id = basename($file, '.svg');
    $iconItems[] = [
        'label' => $lll . 'tx_chanathale_location_property.icon.' . $id,
        'value' => $id,
        'icon' => 'chanathale-locations-property-' . $id,
    ];
}

return [
    'ctrl' => [
        'title' => $lll . 'tx_chanathale_location_property',
        'label' => 'text',
        'label_alt' => 'icon',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        // only edited inside its location (IRRE)
        'hideTable' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
        'typeicon_classes' => [
            'default' => 'chanathale-locations-location',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '--palette--;;property,'
                . '--div--;core.form.tabs:language,--palette--;;language,'
                . '--div--;core.form.tabs:access,--palette--;;hidden',
        ],
    ],
    'palettes' => [
        'property' => [
            'showitem' => 'icon,text,--linebreak--,link',
        ],
        'language' => [
            'showitem' => 'sys_language_uid,l10n_parent',
        ],
        'hidden' => [
            'label' => 'core.form.palettes:visibility',
            'showitem' => 'hidden',
        ],
    ],
    'columns' => [
        'icon' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location_property.icon',
            'l10n_mode' => 'exclude',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => array_merge(
                    [['label' => $lll . 'tx_chanathale_location_property.icon.none', 'value' => '']],
                    $iconItems
                ),
                'fieldWizard' => [
                    'selectIcons' => [
                        'disabled' => false,
                    ],
                ],
                'default' => '',
            ],
        ],
        'text' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location_property.text',
            'description' => $lll . 'tx_chanathale_location_property.text.description',
            'config' => [
                'type' => 'input',
                'required' => true,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'link' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location_property.link',
            'description' => $lll . 'tx_chanathale_location_property.link.description',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page', 'url', 'email', 'telephone', 'file'],
            ],
        ],
        'location' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'core.db.general:enabled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
                'items' => [
                    ['label' => '', 'invertStateDisplay' => true],
                ],
            ],
        ],
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'core.db.general:language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'core.db.general:l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'foreign_table' => 'tx_chanathale_location_property',
                'foreign_table_where' => 'AND {#tx_chanathale_location_property}.{#pid}=###CURRENT_PID### AND {#tx_chanathale_location_property}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
                'relationship' => 'manyToOne',
                'maxitems' => 1,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
                'default' => '',
            ],
        ],
        'l10n_source' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
