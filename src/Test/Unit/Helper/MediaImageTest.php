<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Test\Unit\Helper;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\MediaImage;
use Infrangible\Core\Helper\Stores;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the conversion of images between the database and the form.
 */
class MediaImageTest extends TestCase
{
    /**
     * The address is created from the path, also if the image was saved with the address of an old domain.
     *
     * @dataProvider getStoredImages
     *
     * @param mixed $value
     * @param string|null $expectedUrl
     *
     * @return void
     */
    #[DataProvider('getStoredImages')]
    public function testDecode(mixed $value, ?string $expectedUrl): void
    {
        $image = $this->createMediaImage()->decode($value);

        $this->assertSame($expectedUrl, $image === null ? null : $image[0]['url'] ?? null);
    }

    /**
     * Returns values of the database with the address of the image.
     *
     * @return array<string, array{mixed, string|null}>
     */
    public static function getStoredImages(): array
    {
        return [
            'path'        => ['{"full_path":"wysiwyg/a.png"}', 'https://shop.example/media/wysiwyg/a.png'],
            'old domain'  => [
                '{"full_path":"wysiwyg/a.png","url":"https://old.example/media/wysiwyg/a.png"}',
                'https://shop.example/media/wysiwyg/a.png'
            ],
            'only url'    => [
                '{"url":"https://old.example/media/wysiwyg/a.png"}',
                'https://shop.example/media/wysiwyg/a.png'
            ],
            'other place' => ['{"url":"https://cdn.example/a.png"}', 'https://cdn.example/a.png'],
            'no image'    => ['{"name":"a.png"}', null],
            'no json'     => ['a.png', null],
            'empty'       => ['', null],
            'null'        => [null, null]
        ];
    }

    /**
     * The path of the image is saved, but not its address.
     *
     * @dataProvider getFormImages
     *
     * @param mixed $value
     * @param string $expectedValue
     *
     * @return void
     */
    #[DataProvider('getFormImages')]
    public function testEncode(mixed $value, string $expectedValue): void
    {
        $this->assertSame($expectedValue, $this->createMediaImage()->encode($value));
    }

    /**
     * Returns values of the form with the value for the database.
     *
     * @return array<string, array{mixed, string}>
     */
    public static function getFormImages(): array
    {
        return [
            'upload'      => [
                [['full_path' => 'wysiwyg/a.png', 'name' => 'a.png', 'url' => 'https://shop.example/a.png']],
                '{"full_path":"wysiwyg\/a.png","name":"a.png"}'
            ],
            'gallery'     => [[['url' => '/media/wysiwyg/a.png']], '{"full_path":"wysiwyg\/a.png"}'],
            'no list'     => [['full_path' => 'catalog/a.png'], '{"full_path":"catalog\/a.png"}'],
            'json'        => ['{"full_path":"catalog\/a.png","url":"x"}', '{"full_path":"catalog\/a.png"}'],
            'other place' => [[['url' => 'https://cdn.example/a.png']], '{"url":"https:\/\/cdn.example\/a.png"}'],
            'no image'    => [[['name' => 'a.png']], ''],
            'removed'     => [[], ''],
            'empty'       => ['', ''],
            'null'        => [null, '']
        ];
    }

    /**
     * Images are compared with their path, not with the other data.
     *
     * @return void
     */
    public function testIsSame(): void
    {
        $mediaImage = $this->createMediaImage();
        $image = '{"full_path":"wysiwyg/a.png","name":"a.png"}';

        $this->assertTrue($mediaImage->isSame($image, '{"url":"https://old.example/media/wysiwyg/a.png"}'));
        $this->assertFalse($mediaImage->isSame($image, '{"full_path":"wysiwyg/b.png","name":"a.png"}'));
        $this->assertFalse($mediaImage->isSame($image, ''));
        $this->assertTrue($mediaImage->isSame('', ''));
    }

    /**
     * Creates the tested object.
     *
     * @return MediaImage
     */
    private function createMediaImage(): MediaImage
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getMediaUrl')->willReturn('https://shop.example/media/');

        $variables = new Variables();

        return new MediaImage(new Arrays($variables), new Json($variables), $variables, $storeHelper);
    }
}
