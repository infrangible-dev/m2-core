<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Helper;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;

/**
 * Converts images of the media directory between the database and the image uploader of a form.
 *
 * The database contains the description of the image as JSON, and the form a list with this description. The address is
 * not saved, because it can change.
 */
class MediaImage
{
    /**
     * @param Arrays $arrays
     * @param Json $json
     * @param Variables $variables
     * @param Stores $storeHelper
     */
    public function __construct(
        protected Arrays $arrays,
        protected Json $json,
        protected Variables $variables,
        protected Stores $storeHelper
    ) {
    }

    /**
     * Returns an image from the database as list for the form.
     *
     * @param mixed $value
     *
     * @return array|null
     * @phpstan-return array<int, array<int|string, mixed>>|null
     */
    public function decode(mixed $value): ?array
    {
        $image = is_string($value) && $value !== '' ? $this->json->decode($value) : null;

        if (! is_array($image)) {
            return null;
        }

        $path = $this->getPath($image);

        if ($path !== '') {
            return [['full_path' => $path, 'url' => $this->storeHelper->getMediaUrl() . $path] + $image];
        }

        return isset($image['url']) ? [$image] : null;
    }

    /**
     * Returns an image from the form or the database as JSON for the database, or an empty text without an image.
     *
     * @param mixed $value
     *
     * @return string
     */
    public function encode(mixed $value): string
    {
        $image = is_string($value) && $value !== '' ? $this->json->decode($value) : $value;

        if (is_array($image) && ! $this->arrays->isAssociative($image)) {
            $image = reset($image);
        }

        if (! is_array($image)) {
            return '';
        }

        $path = $this->getPath($image);

        if ($path !== '') {
            $image = ['full_path' => $path] + $image;
            $keys = ['full_path', 'name', 'type', 'size', 'file'];
        } elseif (isset($image['url'])) {
            $keys = ['url', 'name', 'type', 'size', 'file'];
        } else {
            return '';
        }

        return (string)$this->json->encode(array_intersect_key($image, array_flip($keys)));
    }

    /**
     * Checks if two values from the database contain the same image.
     *
     * @param string $value
     * @param string $otherValue
     *
     * @return bool
     */
    public function isSame(string $value, string $otherValue): bool
    {
        return $this->getKey($value) === $this->getKey($otherValue);
    }

    /**
     * Returns the path or the address that identifies an image from the database.
     *
     * @param string $value
     *
     * @return string
     */
    private function getKey(string $value): string
    {
        $image = $value === '' ? null : $this->json->decode($value);

        if (! is_array($image)) {
            return '';
        }

        $path = $this->getPath($image);

        return $path === '' ? $this->variables->stringValueOrDefault($image['url'] ?? '') : $path;
    }

    /**
     * Returns the path of the image in the media directory.
     *
     * Images of the media gallery only have an address.
     *
     * @param array $image
     *
     * @phpstan-param array<int|string, mixed> $image
     *
     * @return string
     */
    private function getPath(array $image): string
    {
        $path = $this->variables->stringValueOrDefault($image['full_path'] ?? '');

        if ($path === '') {
            $url = $this->variables->stringValueOrDefault($image['url'] ?? '');
            $path = preg_match('#(?:^|/)(?:media/|(?=wysiwyg/))(.+)$#', $url, $matches) === 1 ? $matches[1] : '';
        }

        return $path;
    }
}
