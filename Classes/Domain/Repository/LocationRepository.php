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

namespace Chanathale\ChanathaleLocations\Domain\Repository;

use Chanathale\ChanathaleLocations\Domain\Model\Filter;
use Chanathale\ChanathaleLocations\Domain\Model\Location;
use Doctrine\DBAL\Exception;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * Class LocationRepository
 */
class LocationRepository extends Repository
{
    /**
     * Mean earth radius, same value as the former Haversine formula (6371 km)
     */
    private const EARTH_RADIUS_METERS = 6371000;

    /**
     * Columns the result list may be sorted by (first one is the default)
     */
    private const ALLOWED_SORT_FIELDS = ['radius', 'title'];

    /**
     * findByFilter
     * @param Filter $filter
     * @return QueryResultInterface|null
     * @throws Exception
     */
    public function findByFilter (Filter $filter) : array {
        /** @var ConnectionPool $connectionPool */
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable('tx_chanathale_location');
        // deleted, hidden, start-/endtime and fe_group, like any other frontend query
        $queryBuilder->setRestrictions(GeneralUtility::makeInstance(FrontendRestrictionContainer::class));

        // Distance in km between the stored coordinates and the search position. The POINTs are built
        // in the query, so latitude/longitude stay plain DECIMAL columns that TYPO3 can manage
        // (TYPO3's schema handling does not support spatial column types like POINT).
        $distance = sprintf(
            'ST_Distance_Sphere(POINT(%s, %s), POINT(%s, %s), %d) / 1000 AS %s',
            $queryBuilder->quoteIdentifier('longitude'),
            $queryBuilder->quoteIdentifier('latitude'),
            $queryBuilder->createNamedParameter((string)$filter->getLongitude()),
            $queryBuilder->createNamedParameter((string)$filter->getLatitude()),
            self::EARTH_RADIUS_METERS,
            $queryBuilder->quoteIdentifier('radius')
        );

        $sortBy = in_array($filter->getSortBy(), self::ALLOWED_SORT_FIELDS, true)
            ? $filter->getSortBy()
            : self::ALLOWED_SORT_FIELDS[0];

        $queryBuilder->select('*')
            ->addSelectLiteral($distance)
            ->from('tx_chanathale_location')
            ->where(
                $queryBuilder->expr()->eq(
                    'category',
                    $queryBuilder->createNamedParameter((int)$filter->getCategory()?->getUid(), Connection::PARAM_INT)
                )
            )
            ->having(
                $queryBuilder->quoteIdentifier('radius') . ' < '
                . $queryBuilder->createNamedParameter((string)$filter->getRadius()->getRadius())
            )
            ->orderBy($sortBy, 'ASC');

        // sub_categories is a comma separated list of uids: match locations with at least one of the selected ones
        $subCategoryConstraints = [];
        foreach ($filter->getSubcategories() as $subcategory) {
            $subCategoryConstraints[] = $queryBuilder->expr()->inSet(
                'sub_categories',
                $queryBuilder->createNamedParameter((string)$subcategory->getUid())
            );
        }
        if ($subCategoryConstraints !== []) {
            $queryBuilder->andWhere($queryBuilder->expr()->or(...$subCategoryConstraints));
        }

        $resultSet = $queryBuilder->executeQuery()->fetchAllAssociative();

        if (count($resultSet) > 0) {
            return $resultSet;
        }

        return [];
    }

    /**
     * Properties (IRRE tx_chanathale_location_property) of the given locations, sorted like in the backend
     *
     * @param list<int> $locationUids
     * @return array<int, list<array<string, mixed>>> rows (uid, icon, text, link) by location uid
     * @throws Exception
     */
    public function findPropertiesByLocationUids(array $locationUids): array
    {
        $locationUids = array_values(array_filter(array_map('intval', $locationUids)));
        if ($locationUids === []) {
            return [];
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_chanathale_location_property');
        $queryBuilder->setRestrictions(GeneralUtility::makeInstance(FrontendRestrictionContainer::class));

        $rows = $queryBuilder->select('uid', 'location', 'icon', 'text', 'link')
            ->from('tx_chanathale_location_property')
            ->where(
                $queryBuilder->expr()->in(
                    'location',
                    $queryBuilder->createNamedParameter($locationUids, Connection::PARAM_INT_ARRAY)
                )
            )
            ->orderBy('location')
            ->addOrderBy('sorting')
            ->executeQuery()
            ->fetchAllAssociative();

        $properties = [];
        foreach ($rows as $row) {
            if (trim((string)$row['text']) === '') {
                continue;
            }
            $properties[(int)$row['location']][] = $row;
        }

        return $properties;
    }
}
