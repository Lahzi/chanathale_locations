<?php

declare(strict_types=1);

$lll = 'LLL:EXT:chanathale_locations/Resources/Private/Language/locallang_db.xlf:';

return [
    'ctrl' => [
        'title' => $lll . 'tx_chanathale_radius',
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
            'default' => 'chanathale-locations-radius',
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '--div--;core.form.tabs:general,title,radius,'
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
            'label' => $lll . 'tx_chanathale_radius.title',
            'config' => [
                'type' => 'input',
            ],
        ],
        'radius' => [
            'exclude' => true,
            'label' => $lll . 'tx_chanathale_radius.radius',
            'description' => $lll . 'tx_chanathale_radius.radius.description',
            'config' => [
                'type' => 'number',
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
                'foreign_table' => 'tx_chanathale_radius',
                'foreign_table_where' => 'AND {#tx_chanathale_radius}.{#pid}=###CURRENT_PID### AND {#tx_chanathale_radius}.{#sys_language_uid} IN (-1,0)',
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
