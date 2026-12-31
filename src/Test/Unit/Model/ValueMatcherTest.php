<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Test\Unit\Model;

use Infrangible\Core\Model\ValueMatcher;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests comparing the values of entities.
 */
class ValueMatcherTest extends TestCase
{
    /**
     * Every operator compares the values as expected.
     *
     * @param string[] $entityValues
     * @param string $operator
     * @param string $value
     * @param bool $hasOptions
     * @param bool $expected
     *
     * @dataProvider getValues
     * @return void
     */
    #[DataProvider('getValues')]
    public function testMatches(
        array $entityValues,
        string $operator,
        string $value,
        bool $hasOptions,
        bool $expected
    ): void {
        $this->assertSame($expected, (new ValueMatcher())->matches($entityValues, $operator, $value, $hasOptions));
    }

    /**
     * Returns the values.
     *
     * @return array<string, array{string[], string, string, bool, bool}>
     */
    public static function getValues(): array
    {
        return [
            'equal'                    => [['5'], '==', '5', true, true],
            'decimals'                 => [['5.0000'], '==', '5', false, true],
            'upper case'               => [['Bulky'], '==', 'bulky', false, true],
            'other'                    => [['6'], '==', '5', true, false],
            'one of several'           => [['5', '6'], '==', '6', true, true],
            'without value'            => [[], '==', '5', true, false],
            'not equal'                => [['6'], '!=', '5', true, true],
            'not equal, without value' => [[], '!=', '5', true, true],
            'in list'                  => [['6'], '()', '5, 6', true, true],
            'not in list'              => [['7'], '!()', '5,6', true, true],
            'contains'                 => [['Very bulky goods'], '{}', 'bulky', false, true],
            'contains, empty'          => [['Very bulky goods'], '{}', '', false, false],
            'option is no text'        => [['12'], '{}', '1', true, false],
            'does not contain'         => [['Goods'], '!{}', 'bulky', false, true],
            'greater'                  => [['31.5'], '>', '31', false, true],
            'not as text'              => [['9'], '>', '10', false, false],
            'at least'                 => [['31'], '>=', '31', false, true],
            'less'                     => [['30'], '<', '31', false, true],
            'at most'                  => [['32'], '<=', '31', false, false],
            'less, without value'      => [[], '<', '31', false, false],
            'undefined'                => [[], '<=>', '', false, true],
            'unknown operator'         => [['5'], '?', '5', false, false]
        ];
    }
}
