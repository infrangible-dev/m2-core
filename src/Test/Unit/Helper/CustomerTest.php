<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Core\Test\Unit\Helper;

use Infrangible\Core\Helper\Customer;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\Group;
use Magento\Customer\Model\GroupFactory;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory;
use Magento\Customer\Model\ResourceModel\CustomerFactory as CustomerResourceFactory;
use Magento\Customer\Model\ResourceModel\Group as GroupResource;
use Magento\Customer\Model\ResourceModel\Group\CollectionFactory as GroupCollectionFactory;
use Magento\Customer\Model\ResourceModel\GroupFactory as GroupResourceFactory;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests the helper of customers and customer groups.
 */
class CustomerTest extends TestCase
{
    /**
     * A customer group is loaded with the resource of customer groups, not with the resource of customers.
     *
     * @return void
     */
    public function testLoadCustomerGroupUsesGroupResource(): void
    {
        $group = $this->createStub(Group::class);

        $groupFactory = $this->createStub(GroupFactory::class);
        $groupFactory->method('create')->willReturn($group);

        $groupResource = $this->createMock(GroupResource::class);
        $groupResource->expects($this->once())->method('load')->with($group, 3);

        $groupResourceFactory = $this->createStub(GroupResourceFactory::class);
        $groupResourceFactory->method('create')->willReturn($groupResource);

        $customerResourceFactory = $this->createMock(CustomerResourceFactory::class);
        $customerResourceFactory->expects($this->never())->method('create');

        $helper = new Customer(
            $this->createStub(LoggerInterface::class),
            $this->createStub(CustomerFactory::class),
            $customerResourceFactory,
            $this->createStub(CollectionFactory::class),
            $groupFactory,
            $groupResourceFactory,
            $this->createStub(GroupCollectionFactory::class)
        );

        $this->assertSame($group, $helper->loadCustomerGroup(3));
    }
}
