<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Model;

/**
 * Compares the values of an entity, for example a product, with the value of a condition.
 */
class ValueMatcher
{
    /**
     * Checks the values.
     *
     * @param string[] $entityValues no value, one value, or several ones of a multiselect attribute
     * @param string $operator operator of the rules of Magento
     * @param string $value
     * @param bool $hasOptions true if the values are IDs of options, which are only compared as a whole
     *
     * @return bool
     */
    public function matches(array $entityValues, string $operator, string $value, bool $hasOptions): bool
    {
        return match ($operator) {
            '=='    => $this->isAnyEqual($entityValues, [$value]),
            '!='    => ! $this->isAnyEqual($entityValues, [$value]),
            '()'    => $this->isAnyEqual($entityValues, explode(',', $value)),
            '!()'   => ! $this->isAnyEqual($entityValues, explode(',', $value)),
            '{}'    => $this->isAnyContaining($entityValues, $value, $hasOptions),
            '!{}'   => ! $this->isAnyContaining($entityValues, $value, $hasOptions),
            '>='    => $this->isAnyCompared($entityValues, $value, static fn (int $result): bool => $result >= 0),
            '>'     => $this->isAnyCompared($entityValues, $value, static fn (int $result): bool => $result > 0),
            '<='    => $this->isAnyCompared($entityValues, $value, static fn (int $result): bool => $result <= 0),
            '<'     => $this->isAnyCompared($entityValues, $value, static fn (int $result): bool => $result < 0),
            '<=>'   => $entityValues === [],
            default => false
        };
    }

    /**
     * Checks if one of the values of the entity equals one of the values of the condition.
     *
     * @param string[] $entityValues
     * @param string[] $values
     *
     * @return bool
     */
    private function isAnyEqual(array $entityValues, array $values): bool
    {
        foreach ($entityValues as $entityValue) {
            foreach ($values as $value) {
                if ($this->compare($entityValue, trim($value)) === 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Checks if one of the values of the entity contains one of the values of the condition.
     *
     * @param string[] $entityValues
     * @param string $value
     * @param bool $hasOptions
     *
     * @return bool
     */
    private function isAnyContaining(array $entityValues, string $value, bool $hasOptions): bool
    {
        $values = array_filter(
            array_map(trim(...), explode(',', $value)),
            static fn (string $part): bool => $part !== ''
        );

        if ($hasOptions) {
            return $this->isAnyEqual($entityValues, $values);
        }

        foreach ($entityValues as $entityValue) {
            foreach ($values as $part) {
                if (mb_stripos($entityValue, $part) !== false) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Compares the order of the values. An entity without value never matches.
     *
     * @param string[] $entityValues
     * @param string $value
     * @param callable $check
     *
     * @phpstan-param callable(int): bool $check
     *
     * @return bool
     */
    private function isAnyCompared(array $entityValues, string $value, callable $check): bool
    {
        foreach ($entityValues as $entityValue) {
            if ($check($this->compare($entityValue, trim($value)))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compares two values, numbers regardless of their decimals: 5.0000 equals 5.
     *
     * @param string $entityValue
     * @param string $value
     *
     * @return int
     */
    private function compare(string $entityValue, string $value): int
    {
        if (is_numeric($entityValue) && is_numeric($value)) {
            return (float)$entityValue <=> (float)$value;
        }

        return strcmp(mb_strtolower(trim($entityValue)), mb_strtolower($value));
    }
}
