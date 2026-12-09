<?php

/**
 * @file plugins/generic/xmlConverter/classes/GalleyProofFile.inc.php
 *
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @class GalleyProofFile
 *
 * @brief Submission-file data for the proof file behind a galley created from an XML file.
 */

class GalleyProofFile
{
    /**
     * The proof file must point back to its galley (ASSOC_TYPE_REPRESENTATION),
     * as core OJS does for uploaded galley files. The source file's assoc is not
     * copied: production-ready files are not attached to anything, and a galley
     * file without a representation assoc makes the usage-stats loader throw and
     * reject the whole day's log (ojs/customers#170).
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
            'assocType' => ASSOC_TYPE_REPRESENTATION,
            'assocId' => $galleyId,
            'fileStage' => SUBMISSION_FILE_PROOF,
            'mimetype' => $source['mimetype'],
            'locale' => $source['locale'],
            'genreId' => $source['genreId'],
            'submissionId' => $submissionId,
            'uploaderUserId' => $uploaderUserId,
        ];
    }
}
