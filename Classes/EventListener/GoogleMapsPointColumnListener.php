<?php
declare(strict_types=1);

/*
 * This file is part of the TYPO3 extension.
 *
 * (c) 2025 Aphisit Chanathale <info@chanathale.dev>, chanathale GmbH
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

namespace Chanathale\ChanathaleLocations\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Database\Event\AlterTableDefinitionStatementsEvent;

#[AsEventListener(
    identifier: 'chanathale-locations/google-maps-point-column'
)]
final class GoogleMapsPointColumnListener
{
    public function __invoke(AlterTableDefinitionStatementsEvent $event): void
    {
        // Alle TCA-Tabellen durchsuchen nach renderType googleMaps
        $statements = [];

        foreach ($GLOBALS['TCA'] as $tableName => $tableConfig) {
            foreach ($tableConfig['columns'] ?? [] as $fieldName => $fieldConfig) {
                if (($fieldConfig['config']['renderType'] ?? '') === 'googleMap') {
                    $statements[] = sprintf(
                        'CREATE TABLE %s (%s POINT DEFAULT NULL);',
                        $tableName,
                        $fieldName
                    );
                }
            }
        }

        if ($statements !== []) {
            $event->addSqlData(implode("\n", $statements));
        }
    }
}