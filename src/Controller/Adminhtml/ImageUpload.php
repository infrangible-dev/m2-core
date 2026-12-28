<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Controller\Adminhtml;

use FeWeDev\Base\Arrays;
use Infrangible\Core\Helper\Stores;
use Infrangible\Core\Model\ImageUploader;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;

/**
 * Base class of admin controllers for the image uploader of a form. The controllers need their own ACL resource in the
 * constant ADMIN_RESOURCE.
 */
abstract class ImageUpload extends Json implements HttpPostActionInterface
{
    /**
     * @param Arrays $arrays
     * @param \FeWeDev\Base\Json $json
     * @param Context $context
     * @param LoggerInterface $logging
     * @param ImageUploader $imageUploader
     * @param Stores $storeHelper
     */
    public function __construct(
        Arrays $arrays,
        \FeWeDev\Base\Json $json,
        Context $context,
        LoggerInterface $logging,
        protected ImageUploader $imageUploader,
        protected Stores $storeHelper
    ) {
        parent::__construct($arrays, $json, $context, $logging);
    }

    /**
     * Returns the directory of the images in the media directory.
     *
     * @return string
     */
    abstract protected function getDirectory(): string;

    /**
     * Saves the image, and returns its description for the form.
     *
     * @return ResponseInterface
     * @throws \Exception
     */
    public function execute(): ResponseInterface
    {
        $request = $this->getRequest();
        $files = $request instanceof Http ? $request->getFiles() : null;
        $file = $files instanceof \Traversable ? $this->getFile(iterator_to_array($files)) : null;

        try {
            if ($file === null) {
                throw new LocalizedException(__('Please upload an image in the format JPG, PNG or GIF.'));
            }

            $image = $this->imageUploader->save($file, $this->getDirectory());

            $this->setResponseValues(
                $image + ['error' => 0, 'url' => $this->storeHelper->getMediaUrl() . $image['full_path']]
            );
        } catch (LocalizedException $exception) {
            $this->setResponseValues(['error' => $exception->getMessage(), 'errorcode' => $exception->getCode()]);
        }

        return $this->getResponse();
    }

    /**
     * Returns the uploaded file, which is nested like the name of its field in the form.
     *
     * @param array $files
     * @phpstan-param array<int|string, mixed> $files
     *
     * @return array|null
     * @phpstan-return array<int|string, mixed>|null
     */
    private function getFile(array $files): ?array
    {
        if (isset($files['tmp_name'])) {
            return $files;
        }

        $files = reset($files);

        return is_array($files) ? $this->getFile($files) : null;
    }
}
