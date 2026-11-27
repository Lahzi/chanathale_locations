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
use Doctrine\DBAL\Query\QueryBuilder;
use TYPO3\CMS\Core\Database\ConnectionPool;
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
     * findByFilter
     * @param Filter $filter
     * @return QueryResultInterface|null
     * @throws Exception
     */
    public function findByFilter (Filter $filter) : array {
        /** @var ConnectionPool $connectionPool */
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        /** @var QueryBuilder $queryBuilder */
        $queryBuilder = $connectionPool->getQueryBuilderForTable('tx_chanathale_location')->getConcreteQueryBuilder();

        // Distance in km between the stored coordinates and the search position. The POINTs are built
        // in the query, so latitude/longitude stay plain DECIMAL columns that TYPO3 can manage
        // (TYPO3's schema handling does not support spatial column types like POINT).
        $distance = sprintf(
            'ST_Distance_Sphere(POINT(longitude, latitude), POINT(%s, %s), %d) / 1000 AS radius',
            $queryBuilder->createNamedParameter((string)$filter->getLongitude()),
            $queryBuilder->createNamedParameter((string)$filter->getLatitude()),
            self::EARTH_RADIUS_METERS
        );

        $queryBuilder->select('*', $distance)
            ->from('tx_chanathale_location')
            ->where(
                $queryBuilder->expr()->eq('category', (string)$filter->getCategory()->getUid())
            )
            ->having('radius < ' . $queryBuilder->createNamedParameter((string)$filter->getRadius()->getRadius()))
            ->orderBy($filter->getSortBy(), 'ASC');

        if ($filter->getSubcategories()->count() > 0) {
            // prepare inSet
            $subCategoryUids = [];
            foreach ($filter->getSubcategories() as $subcategory) {
                $subCategoryUids[] = $subcategory->getUid();
            }

            $queryBuilder->andWhere(
                $queryBuilder->expr()->inSet('subcategory', implode($subCategoryUids))
            );
        }

        $resultSet = $queryBuilder->executeQuery()->fetchAllAssociative();

        if (count($resultSet) > 0) {
            return $resultSet;
        }

        return [];
    }
}