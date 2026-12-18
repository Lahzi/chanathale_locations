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

namespace Chanathale\ChanathaleLocations\Controller;

use Chanathale\ChanathaleLocations\Domain\Model\Category;
use Chanathale\ChanathaleLocations\Domain\Model\Filter;
use Chanathale\ChanathaleLocations\Domain\Repository\CategoryRepository;
use Chanathale\ChanathaleLocations\Domain\Repository\LocationRepository;
use Chanathale\ChanathaleLocations\Utility\ContentObjectUtility;
use Doctrine\DBAL\Exception;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Class LocationController
 */
class LocationController extends ActionController
{
    /**
     * @param CategoryRepository $categoryRepository
     * @param LocationRepository $locationRepository
     */
    public function __construct(
        private CategoryRepository $categoryRepository,
        private LocationRepository $locationRepository
    ) {
    }

    /**
     * searchAction
     * @param Filter|null $filter
     * @return ResponseInterface
     * @throws SiteNotFoundException
     * @throws Exception
     */
    public function searchAction (?Filter $filter = null) : ResponseInterface {
        $isAjax = $filter instanceof Filter;

        if ($isAjax) {
            $cObj = ContentObjectUtility::getContentObjectByUid($filter->getContentElementUid());
            $data = $cObj->data;
        } else {
            /** @var ContentObjectRenderer $contentObject */
            $contentObject = $this->request->getAttribute('currentContentObject');
            $data = $contentObject->data;
        }

        $categoryUid = $data['chanathale_search_category'] ?? 0;
        $category = $this->categoryRepository->findByUid($categoryUid);
        if ($category instanceof Category) {
            $data['chanathale_search_category'] = $category;
        }

        $siteFinder = GeneralUtility::makeInstance(SiteFinder::class);
        $site = $siteFinder->getSiteByPageId($data['pid']);
        $siteSettings = $site->getSettings();
        $apiKey = (string)$siteSettings->get('chanathalelocations.googleApiKey', '');
        $mapId = (string)$siteSettings->get('chanathalelocations.googleMapId', '');
        // site setting: false when the site package brings its own stylesheet (the JavaScript works without it)
        $includeCss = (bool)$siteSettings->get('chanathalelocations.includeCss', true);

        if (!$isAjax) {
            $filter = new Filter();
        }
        $filter->setCategory($category);

        $this->view->assign('data', $data);
        $this->view->assign('filter', $filter);
        $this->view->assign('apiKey', $apiKey);
        $this->view->assign('mapId', $mapId);
        $this->view->assign('isAjax', $isAjax);
        $this->view->assign('includeCss', $includeCss);

        if ($isAjax) {
            $resultSet = $this->locationRepository->findByFilter($filter);
            // generic properties (icon + text, optional link) of each location, as $item.properties in the template
            $properties = $this->locationRepository->findPropertiesByLocationUids(
                array_map(static fn (array $row): int => (int)$row['uid'], $resultSet)
            );
            foreach ($resultSet as &$row) {
                $row['properties'] = $properties[(int)$row['uid']] ?? [];
            }
            unset($row);
            $this->view->assign('resultSet', $resultSet);

            $locations = array_map(static fn (array $row): array => [
                'uid' => (int)$row['uid'],
                'title' => (string)$row['title'],
                'address' => (string)($row['address'] ?? ''),
                'lat' => (float)$row['latitude'],
                'lng' => (float)$row['longitude'],
                'distance' => round((float)$row['radius'], 2),
                'properties' => array_map(static fn (array $property): array => [
                    'icon' => (string)$property['icon'],
                    'text' => (string)$property['text'],
                ], $row['properties']),
            ], $resultSet);

            // Stop the page rendering and send only the JSON for the AJAX search (instead of echo + exit)
            throw new PropagateResponseException($this->jsonResponse((string)json_encode([
                'html' => trim((string)$this->view->render()),
                'count' => count($locations),
                'radius' => $filter->getRadius()->getRadius(),
                'locations' => $locations,
            ])));
        }

        return $this->htmlResponse();
    }
}