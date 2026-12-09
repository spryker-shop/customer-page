<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\CustomerPage\Form\DataProvider;

use Codeception\Test\Unit;
use SprykerShop\Yves\CustomerPage\CustomerPageConfig;
use SprykerShop\Yves\CustomerPage\Form\DataProvider\OrderSearchFormDataProvider;
use SprykerShop\Yves\CustomerPage\Form\OrderSearchForm;
use SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface;

/**
 * @group SprykerShopTest
 * @group Yves
 * @group CustomerPage
 * @group Form
 * @group DataProvider
 * @group OrderSearchFormDataProviderTest
 */
class OrderSearchFormDataProviderTest extends Unit
{
    protected const string SEARCH_TYPE_ALL = 'all';

    protected const string SEARCH_TYPE_ITEM_SKU = 'itemSku';

    protected const string SEARCH_TYPE_OF_PLUGIN = 'customerItemNumber';

    protected const string GLOSSARY_KEY_OF_PLUGIN = 'product_experience_management.customer_item_number.label';

    protected const string GLOSSARY_KEY_OF_CONFIGURED_SEARCH_TYPE_ALL = 'customer.order_history.search_type.all';

    protected const string TIMEZONE = 'Europe/Berlin';

    public function testGetOptionsReturnsTheConfiguredSearchTypesWhenNoPluginIsWired(): void
    {
        // Arrange
        $orderSearchFormDataProvider = new OrderSearchFormDataProvider(
            $this->createCustomerPageConfigMock([static::SEARCH_TYPE_ALL, static::SEARCH_TYPE_ITEM_SKU]),
            static::TIMEZONE,
        );

        // Act
        $options = $orderSearchFormDataProvider->getOptions();

        // Assert
        $this->assertSame([
            'customer.order_history.search_type.all' => static::SEARCH_TYPE_ALL,
            'customer.order_history.search_type.itemSku' => static::SEARCH_TYPE_ITEM_SKU,
        ], $options[OrderSearchForm::OPTION_ORDER_SEARCH_TYPES]);
    }

    /**
     * A plugin brings the glossary key of its own label, so it does not have to ship a key in the namespace of
     * `CustomerPage`.
     */
    public function testGetOptionsLabelsTheSearchTypeOfAPluginWithTheGlossaryKeyThePluginReturns(): void
    {
        // Arrange
        $orderSearchFormDataProvider = new OrderSearchFormDataProvider(
            $this->createCustomerPageConfigMock([static::SEARCH_TYPE_ALL, static::SEARCH_TYPE_ITEM_SKU]),
            static::TIMEZONE,
            [$this->createOrderSearchTypeProviderPluginMock([
                static::SEARCH_TYPE_OF_PLUGIN => static::GLOSSARY_KEY_OF_PLUGIN,
            ])],
        );

        // Act
        $options = $orderSearchFormDataProvider->getOptions();

        // Assert
        $this->assertSame([
            'customer.order_history.search_type.all' => static::SEARCH_TYPE_ALL,
            'customer.order_history.search_type.itemSku' => static::SEARCH_TYPE_ITEM_SKU,
            static::GLOSSARY_KEY_OF_PLUGIN => static::SEARCH_TYPE_OF_PLUGIN,
        ], $options[OrderSearchForm::OPTION_ORDER_SEARCH_TYPES]);
    }

    /**
     * The first option is the one the form preselects, so a plugin must not be able to take that place or to
     * relabel a configured search type.
     */
    public function testGetOptionsKeepsTheConfiguredSearchTypeFirstWhenAPluginRepeatsIt(): void
    {
        // Arrange
        $orderSearchFormDataProvider = new OrderSearchFormDataProvider(
            $this->createCustomerPageConfigMock([static::SEARCH_TYPE_ALL, static::SEARCH_TYPE_ITEM_SKU]),
            static::TIMEZONE,
            [$this->createOrderSearchTypeProviderPluginMock([
                static::SEARCH_TYPE_ITEM_SKU => static::GLOSSARY_KEY_OF_PLUGIN,
                static::SEARCH_TYPE_OF_PLUGIN => static::GLOSSARY_KEY_OF_PLUGIN,
            ])],
        );

        // Act
        $options = $orderSearchFormDataProvider->getOptions();

        // Assert
        $this->assertSame([
            'customer.order_history.search_type.all' => static::SEARCH_TYPE_ALL,
            'customer.order_history.search_type.itemSku' => static::SEARCH_TYPE_ITEM_SKU,
            static::GLOSSARY_KEY_OF_PLUGIN => static::SEARCH_TYPE_OF_PLUGIN,
        ], $options[OrderSearchForm::OPTION_ORDER_SEARCH_TYPES]);
    }

    /**
     * The label is the array key, so a plugin reusing a configured key would otherwise replace that entry in
     * place and silently take over the preselected first option.
     */
    public function testGetOptionsKeepsTheConfiguredSearchTypeWhenAPluginReusesItsGlossaryKey(): void
    {
        // Arrange
        $orderSearchFormDataProvider = new OrderSearchFormDataProvider(
            $this->createCustomerPageConfigMock([static::SEARCH_TYPE_ALL, static::SEARCH_TYPE_ITEM_SKU]),
            static::TIMEZONE,
            [$this->createOrderSearchTypeProviderPluginMock([
                static::SEARCH_TYPE_OF_PLUGIN => static::GLOSSARY_KEY_OF_CONFIGURED_SEARCH_TYPE_ALL,
            ])],
        );

        // Act
        $options = $orderSearchFormDataProvider->getOptions();

        // Assert
        $this->assertSame([
            static::GLOSSARY_KEY_OF_CONFIGURED_SEARCH_TYPE_ALL => static::SEARCH_TYPE_ALL,
            'customer.order_history.search_type.itemSku' => static::SEARCH_TYPE_ITEM_SKU,
        ], $options[OrderSearchForm::OPTION_ORDER_SEARCH_TYPES]);
    }

    /**
     * Two search types sharing one label would otherwise collapse into one entry, dropping the first silently.
     */
    public function testGetOptionsKeepsTheFirstSearchTypeWhenAPluginReturnsOneGlossaryKeyForTwo(): void
    {
        // Arrange
        $orderSearchFormDataProvider = new OrderSearchFormDataProvider(
            $this->createCustomerPageConfigMock([static::SEARCH_TYPE_ALL]),
            static::TIMEZONE,
            [$this->createOrderSearchTypeProviderPluginMock([
                static::SEARCH_TYPE_OF_PLUGIN => static::GLOSSARY_KEY_OF_PLUGIN,
                static::SEARCH_TYPE_ITEM_SKU => static::GLOSSARY_KEY_OF_PLUGIN,
            ])],
        );

        // Act
        $options = $orderSearchFormDataProvider->getOptions();

        // Assert
        $this->assertSame([
            static::GLOSSARY_KEY_OF_CONFIGURED_SEARCH_TYPE_ALL => static::SEARCH_TYPE_ALL,
            static::GLOSSARY_KEY_OF_PLUGIN => static::SEARCH_TYPE_OF_PLUGIN,
        ], $options[OrderSearchForm::OPTION_ORDER_SEARCH_TYPES]);
    }

    /**
     * @param list<string> $searchTypes
     *
     * @return \SprykerShop\Yves\CustomerPage\CustomerPageConfig
     */
    protected function createCustomerPageConfigMock(array $searchTypes): CustomerPageConfig
    {
        $customerPageConfigMock = $this->createMock(CustomerPageConfig::class);
        $customerPageConfigMock->method('getOrderSearchTypes')->willReturn($searchTypes);

        return $customerPageConfigMock;
    }

    /**
     * @param array<string, string> $searchTypeGlossaryKeys Label glossary keys indexed by order search type.
     *
     * @return \SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface
     */
    protected function createOrderSearchTypeProviderPluginMock(
        array $searchTypeGlossaryKeys
    ): OrderSearchTypeProviderPluginInterface {
        $orderSearchTypeProviderPluginMock = $this->createMock(OrderSearchTypeProviderPluginInterface::class);
        $orderSearchTypeProviderPluginMock
            ->method('getSearchTypeGlossaryKeysIndexedBySearchType')
            ->willReturn($searchTypeGlossaryKeys);

        return $orderSearchTypeProviderPluginMock;
    }
}
