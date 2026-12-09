<?php

/**
 * @file plugins/generic/xmlConverter/classes/models/GalleyProofFile.php
 *
 * Copyright (c) 2014-2025 Simon Fraser University
 * Copyright (c) 2003-2026 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @class GalleyProofFile
 *
 * @ingroup plugins_generic_xmlconverter
 *
 * @brief Submission-file data for the proof file behind a galley created from an XML file.
 */

namespace APP\plugins\generic\xmlConverter\classes\models;

use APP\core\Application;
use InvalidArgumentException;
use PKP\submissionFile\SubmissionFile;

class GalleyProofFile
{
    /**
     * The proof file must point back to its galley (ASSOC_TYPE_REPRESENTATION),
     * as core OJS does for uploaded galley files. The source file's assoc is not
     * copied: production-ready files are not attached to anything, and a galley
     * file without a representation assoc breaks the usage-stats loader
     * (ojs/customers#170).
     *
     * @param array $source assocType, assocId, mimetype, locale, genreId of the source submission file
     */
    public static function data(array $source, int $fileId, int $submissionId, int $galleyId, ?int $uploaderUserId): array
    {
        if ($galleyId <= 0) {
            throw new InvalidArgumentException('A proof file needs the id of an existing galley.');
        }

        return [
            'fileId' => $fileId,
            'assocType' => Application::ASSOC_TYPE_REPRESENTATION,
            'assocId' => $galleyId,
            'fileStage' => SubmissionFile::SUBMISSION_FILE_PROOF,
            'mimetype' => $source['mimetype'],
            'locale' => $source['locale'],
            'genreId' => $source['genreId'],
            'submissionId' => $submissionId,
            'uploaderUserId' => $uploaderUserId,
        ];
    }
}
