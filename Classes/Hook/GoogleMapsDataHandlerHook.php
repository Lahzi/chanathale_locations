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

namespace Chanathale\ChanathaleLocations\Hook;

use TYPO3\CMS\Core\DataHandling\DataHandler;

/**
 * Class GoogleMapsDataHandlerHook
 */
final class GoogleMapsDataHandlerHook
{
    public function processDatamap_afterDatabaseOperations(
        string $status,
        string $table,
        string|int $id,
        array $fieldArray,
        DataHandler $dataHandler
    ): void {
        // Prüfen ob diese Tabelle googleMaps-Felder hat
        $googleMapsFields = $this->getGoogleMapsFields($table);
        if (empty($googleMapsFields)) {
            return;
        }

        // Echte UID bei neuen Datensätzen
        $uid = ($status === 'new')
            ? $dataHandler->substNEWwithIDs[$id] ?? null
            : $id;

        if (!$uid) {
            return;
        }

        foreach ($googleMapsFields as $fieldName => $fieldConfig) {
            $latField = $fieldConfig['config']['latField'] ?? $fieldName . '_lat';
            $lngField = $fieldConfig['config']['lngField'] ?? $fieldName . '_lng';

            // Werte aus dem gespeicherten fieldArray holen
            // (kommen vom JS über Hidden Inputs)
            $lat = $fieldArray[$latField] ?? null;
            $lng = $fieldArray[$lngField] ?? null;

            if ($lat === null || $lng === null || $lat === '' || $lng === '') {
                continue;
            }

            $lat = (float)$lat;
            $lng = (float)$lng;

            // POINT direkt mit raw SQL schreiben
            // (Doctrine kennt POINT nicht nativ)
            $connection = GeneralUtility::makeInstance(ConnectionPool::class)
                ->getConnectionForTable($table);

            $connection->executeStatement(
                sprintf(
                    'UPDATE %s SET %s = ST_GeomFromText(:point) WHERE uid = :uid',
                    $connection->quoteIdentifier($table),
                    $connection->quoteIdentifier($fieldName)
                ),
                [
                    'point' => sprintf('POINT(%f %f)', $lng, $lat),
                    'uid' => (int)$uid,
                ]
            );
        }
    }

    private function getGoogleMapsFields(string $table): array
    {
        $result = [];
        foreach ($GLOBALS['TCA'][$table]['columns'] ?? [] as $fieldName => $fieldConfig) {
            if (($fieldConfig['config']['renderType'] ?? '') === 'googleMaps') {
                $result[$fieldName] = $fieldConfig;
            }
        }
        return $result;
    }
}