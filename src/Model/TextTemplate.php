<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Model;

/**
 * Builds a text from a template with placeholders.
 *
 * A placeholder {{code}} stands for a value. Text in square brackets is left out if one of its own placeholders has no
 * value, for example "{{name}}[, {{width}} x {{height}} cm]". Sections can be nested; the placeholders of a nested
 * section only decide on this section.
 */
class TextTemplate
{
    /**
     * Returns the codes of the placeholders.
     *
     * @param string $template
     *
     * @return string[]
     */
    public function getCodes(string $template): array
    {
        preg_match_all('/{{(.*?)}}/s', $template, $matches);

        return array_values(
            array_filter(
                array_unique(array_map(trim(...), $matches[ 1 ])),
                static fn (string $code): bool => $code !== ''
            )
        );
    }

    /**
     * Returns the text.
     *
     * @param string $template
     * @param array $values the values by code
     *
     * @phpstan-param array<string, string> $values
     *
     * @return string
     */
    public function render(string $template, array $values): string
    {
        [$text] = $this->renderSection($template, $values, 0, false);

        return $text;
    }

    /**
     * Renders the template from the position to the end of the section.
     *
     * @param string $template
     * @param array $values
     * @param int $position the position after the opening bracket of the section, 0 for the whole template
     * @param bool $isNested whether the section is in square brackets and ends at the closing bracket
     *
     * @phpstan-param array<string, string> $values
     *
     * @return array{0: string, 1: bool, 2: int} the text, whether all placeholders of the section have a value, and the
     *     position after the section
     */
    private function renderSection(string $template, array $values, int $position, bool $isNested): array
    {
        $text = '';
        $isComplete = true;
        $length = strlen($template);

        while ($position < $length) {
            $character = $template[ $position ];

            if ($character === '[') {
                [$sectionText, $isSectionComplete, $position] =
                    $this->renderSection($template, $values, $position + 1, true);

                $text .= $isSectionComplete ? $sectionText : '';

                continue;
            }

            if ($character === ']' && $isNested) {
                return [$text, $isComplete, $position + 1];
            }

            $end = substr($template, $position, 2) === '{{' ? strpos($template, '}}', $position) : false;

            if ($end !== false) {
                $value = $values[ trim(substr($template, $position + 2, $end - $position - 2)) ] ?? '';

                $isComplete = $isComplete && $value !== '';
                $text .= $value;
                $position = $end + 2;

                continue;
            }

            $text .= $character;
            $position++;
        }

        return [$text, $isComplete, $position];
    }
}
