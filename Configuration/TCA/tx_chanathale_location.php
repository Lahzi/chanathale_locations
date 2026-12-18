<?php

declare(strict_types=1);

$lll = 'LLL:EXT:chanathale_locations/Resources/Private/Language/locallang_db.xlf:';

return [
    'ctrl' => [
        'title' => $lll . 'tx_chanathale_location',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'sortby' => 'sorting',
        'editlock' => 'editlock',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
            'fe_group' => 'fe_group',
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
            'showitem' => '--div--;core.form.tabs:general,title,address,category,sub_categories,latitude,longitude,coordinates,'
                . '--div--;' . $lll . 'tx_chanathale_location.tabs.properties,properties,'
                . '--div--;core.form.tabs:language,--palette--;;language,'
                . '--div--;core.form.tabs:access,--palette--;;hidden,--palette--;;access',
        ],
    ],
    'palettes' => [
        'language' => [
            'showitem' => 'sys_language_uid,l10n_parent',
        ],
        'hidden' => [
            'label' => 'core.form.palettes:visibility',
            'showitem' => 'hidden',
        ],
        'access' => [
            'label' => 'core.form.palettes:access',
            'showitem' => 'starttime;core.db.general:starttime,endtime;core.db.general:endtime,--linebreak--,'
                . 'fe_group;core.db.general:fe_group,--linebreak--,editlock',
        ],
    ],
    'columns' => [
        'title' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.title',
            'config' => [
                'type' => 'input',
            ],
        ],
        'address' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.address',
            'description' => $lll . 'tx_chanathale_location.address.description',
            'config' => [
                'type' => 'input',
            ],
        ],
        'category' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.category',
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
        'sub_categories' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.sub_categories',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_chanathale_subcategory',
                'foreign_table_where' => 'AND tx_chanathale_subcategory.deleted = 0 AND tx_chanathale_subcategory.hidden = 0 ORDER BY tx_chanathale_subcategory.title ASC',
                'items' => [],
            ],
        ],
        'latitude' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.latitude',
            'description' => $lll . 'tx_chanathale_location.latitude.description',
            'config' => [
                'type' => 'input',
                'renderType' => 'coordinate',
                'required' => true,
            ],
        ],
        'longitude' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.longitude',
            'description' => $lll . 'tx_chanathale_location.longitude.description',
            'config' => [
                'type' => 'input',
                'renderType' => 'coordinate',
                'required' => true,
            ],
        ],
        'coordinates' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.coordinates',
            'description' => $lll . 'tx_chanathale_location.coordinates.description',
            'config' => [
                'type' => 'input',
                'renderType' => 'googleMap',
                'eval' => 'trim',
            ],
        ],
        // Generic properties of the location (icon + text, optional link), e.g. phone, opening hours, services
        'properties' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_location.properties',
            'description' => $lll . 'tx_chanathale_location.properties.description',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_chanathale_location_property',
                'foreign_field' => 'location',
                'foreign_sortby' => 'sorting',
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'useSortable' => true,
                    'showPossibleLocalizationRecords' => true,
                    'levelLinksPosition' => 'bottom',
                    'newRecordLinkTitle' => $lll . 'tx_chanathale_location.properties.new',
                ],
                'behaviour' => [
                    'enableCascadingDelete' => true,
                ],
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
        'starttime' => [
            'exclude' => true,
            'label' => 'core.db.general:starttime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'core.db.general:endtime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
                'range' => [
                    'upper' => 4291743600,
                ],
            ],
        ],
        'fe_group' => [
            'exclude' => true,
            'label' => 'core.db.general:fe_group',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'size' => 5,
                'maxitems' => 20,
                'items' => [
                    ['label' => 'core.db.general:fe_group.hide_at_login', 'value' => -1],
                    ['label' => 'core.db.general:fe_group.any_login', 'value' => -2],
                    ['label' => 'core.db.general:fe_group.usergroups', 'value' => '--div--'],
                ],
                'exclusiveKeys' => '-1,-2',
                'foreign_table' => 'fe_groups',
            ],
        ],
        'editlock' => [
            'displayCond' => 'HIDE_FOR_NON_ADMINS',
            'label' => 'core.db.general:editlock',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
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
                'foreign_table' => 'tx_chanathale_location',
                'foreign_table_where' => 'AND {#tx_chanathale_location}.{#pid}=###CURRENT_PID### AND {#tx_chanathale_location}.{#sys_language_uid} IN (-1,0)',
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
