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

namespace Chanathale\ChanathaleLocations\Utility;

use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Class ContentObjectUtility
 */
class ContentObjectUtility
{
    /**
     * getContentObjectByUid
     * @param int $uid
     * @return ContentObjectRenderer|null
     */
    public static function getContentObjectByUid(int $uid): ?\TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer
    {
        if ($uid <= 0) {
            return null;
        }
        $record = BackendUtility::getRecord('tt_content', $uid);

        $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $cObj->start($record, 'tt_content');

        return $cObj;
    }
}