<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Test\Unit\Model;

use Infrangible\Core\Model\TextTemplate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests building texts from templates.
 */
class TextTemplateTest extends TestCase
{
    /**
     * Placeholders are replaced, and incomplete sections are left out.
     *
     * @param string $template
     * @param string $expected
     *
     * @dataProvider getTemplates
     * @return void
     */
    #[DataProvider('getTemplates')]
    public function testRender(string $template, string $expected): void
    {
        $values = ['name' => 'Größe [A]', 'width' => '20', 'height' => '30', 'color' => ''];

        $this->assertSame($expected, (new TextTemplate())->render($template, $values));
    }

    /**
     * Returns the templates.
     *
     * @return array<string, array{string, string}>
     */
    public static function getTemplates(): array
    {
        return [
            'text'               => ['Plain text', 'Plain text'],
            'values'             => ['{{name}}: {{ width }}', 'Größe [A]: 20'],
            'unknown value'      => ['{{name}} {{unknown}}', 'Größe [A] '],
            'complete section'   => ['Size[ {{width}} x {{height}} cm]', 'Size 20 x 30 cm'],
            'incomplete section' => ['Size[ {{width}} in {{color}}]', 'Size'],
            'nested section'     => ['Size[ {{width}}[ in {{color}}] cm]', 'Size 20 cm'],
            'unclosed'           => ['{{name', '{{name']
        ];
    }

    /**
     * Every code is returned once.
     *
     * @return void
     */
    public function testGetCodes(): void
    {
        $this->assertSame(
            ['name', 'width'],
            (new TextTemplate())->getCodes('{{name}}[ {{ width }}] {{name}} {{}} {other}')
        );
    }
}
