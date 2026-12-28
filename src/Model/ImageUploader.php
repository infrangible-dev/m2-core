<?php /** @noinspection PhpDeprecationInspection Magento still supports media files in the database. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\MediaStorage\Helper\File\Storage\Database;
use Magento\MediaStorage\Model\File\UploaderFactory;

/**
 * Saves uploaded images in the media directory.
 */
class ImageUploader
{
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];

    private const MIME_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    /**
     * @param UploaderFactory $uploaderFactory
     * @param Filesystem $filesystem
     * @param Database $fileStorageDatabase
     */
    public function __construct(
        protected UploaderFactory $uploaderFactory,
        protected Filesystem $filesystem,
        protected Database $fileStorageDatabase
    ) {
    }

    /**
     * Saves an uploaded file, and returns its description for the image uploader of a form.
     *
     * @param array $file
     * @param string $directory the directory in the media directory
     *
     * @phpstan-param array<int|string, mixed> $file
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     * @throws LocalizedException
     * @throws \Exception
     */
    public function save(array $file, string $directory): array
    {
        $uploader = $this->uploaderFactory->create(['fileId' => $file]);
        $uploader->setAllowedExtensions(self::EXTENSIONS);
        $uploader->setAllowRenameFiles(true);

        if (! $uploader->checkMimeType(self::MIME_TYPES)) {
            throw new LocalizedException(__('Please upload an image in the format JPG, PNG or GIF.'));
        }

        $result = $uploader->save(
            $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)->getAbsolutePath($directory)
        );

        $path = $directory . '/' . $uploader->getUploadedFileName();

        $this->fileStorageDatabase->saveFile($path);

        return [
            'name'      => $uploader->getUploadedFileName(),
            'file'      => $uploader->getUploadedFileName(),
            'full_path' => $path,
            'type'      => $result['type'] ?? null,
            'size'      => $result['size'] ?? null
        ];
    }
}
