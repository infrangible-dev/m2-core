<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Model\Config\Source;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Agreement as AgreementHelper;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * The agreements of the checkout. Magento_CheckoutAgreements must be installed.
 */
class Agreement implements OptionSourceInterface
{
    /**
     * @param AgreementHelper $agreementHelper
     * @param Variables $variables
     */
    public function __construct(protected AgreementHelper $agreementHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the options.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [['value' => '', 'label' => '']];

        foreach ($this->agreementHelper->getAgreementCollection()->getItems() as $agreement) {
            $options[] = [
                'value' => $this->variables->stringValueOrDefault($agreement->getData('agreement_id')),
                'label' => $this->variables->stringValueOrDefault($agreement->getData('name'))
            ];
        }

        return $options;
    }
}
