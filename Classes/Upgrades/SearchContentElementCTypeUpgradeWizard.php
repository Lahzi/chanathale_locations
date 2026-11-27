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

namespace Chanathale\ChanathaleLocations\Upgrades;

use TYPO3\CMS\Core\Attribute\UpgradeWizard;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Upgrades\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Core\Upgrades\UpgradeWizardInterface;

/**
 * The location search was a Content Blocks content element (CType "chanathale_chanathalelocations_search").
 * It is now a regular Extbase plugin content element (CType "chanathalelocations_pinsearch").
 * The field chanathale_search_category keeps its name, so only the CType has to change.
 */
#[UpgradeWizard('chanathaleLocations_searchContentElementCType')]
final readonly class SearchContentElementCTypeUpgradeWizard implements UpgradeWizardInterface
{
    private const OLD_CTYPE = 'chanathale_chanathalelocations_search';
    private const NEW_CTYPE = 'chanathalelocations_pinsearch';

    public function __construct(
        private ConnectionPool $connectionPool,
    ) {
    }

    public function getTitle(): string
    {
        return 'Chanathale Locations: migrate location search content elements';
    }

    public function getDescription(): string
    {
        return 'Changes the CType of location search content elements from "' . self::OLD_CTYPE
            . '" (Content Blocks) to "' . self::NEW_CTYPE . '" (Extbase plugin).';
    }

    public function updateNecessary(): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()->removeAll();

        return (int)$queryBuilder
            ->count('uid')
            ->from('tt_content')
            ->where($queryBuilder->expr()->eq('CType', $queryBuilder->createNamedParameter(self::OLD_CTYPE)))
            ->executeQuery()
            ->fetchOne() > 0;
    }

    public function executeUpdate(): bool
    {
        $this->connectionPool->getConnectionForTable('tt_content')->update(
            'tt_content',
            ['CType' => self::NEW_CTYPE],
            ['CType' => self::OLD_CTYPE]
        );

        return true;
    }

    public function getPrerequisites(): array
    {
        return [
            DatabaseUpdatedPrerequisite::class,
        ];
    }
}
