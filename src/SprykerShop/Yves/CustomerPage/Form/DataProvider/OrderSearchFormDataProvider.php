<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\CustomerPage\Form\DataProvider;

use SprykerShop\Yves\CustomerPage\CustomerPageConfig;
use SprykerShop\Yves\CustomerPage\Form\OrderSearchForm;
use SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface;

class OrderSearchFormDataProvider
{
    /**
     * @var \SprykerShop\Yves\CustomerPage\CustomerPageConfig
     */
    protected $customerPageConfig;

    /**
     * @var string|null
     */
    protected $currentTimezone;

    /**
     * @var array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface>
     */
    protected array $orderSearchTypeProviderPlugins;

    /**
     * @param array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface> $orderSearchTypeProviderPlugins
     */
    public function __construct(
        CustomerPageConfig $customerPageConfig,
        ?string $currentTimezone,
        array $orderSearchTypeProviderPlugins = []
    ) {
        $this->customerPageConfig = $customerPageConfig;
        $this->currentTimezone = $currentTimezone;
        $this->orderSearchTypeProviderPlugins = $orderSearchTypeProviderPlugins;
    }

    /**
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        return [
            OrderSearchForm::OPTION_ORDER_SEARCH_TYPES => $this->getOrderSearchTypes(),
            OrderSearchForm::OPTION_CURRENT_TIMEZONE => $this->getStoreTimezone(),
        ];
    }

    /**
     * @return array<string, string> Search types indexed by the glossary key of their label.
     */
    protected function getOrderSearchTypes(): array
    {
        $searchTypes = [];

        foreach ($this->customerPageConfig->getOrderSearchTypes() as $searchType) {
            $searchTypes[$this->generateSearchTypeGlossaryKey($searchType)] = $searchType;
        }

        foreach ($this->orderSearchTypeProviderPlugins as $orderSearchTypeProviderPlugin) {
            $searchTypes = $this->addSearchTypesOfPlugin($searchTypes, $orderSearchTypeProviderPlugin);
        }

        return $searchTypes;
    }

    /**
     * @param array<string, string> $searchTypes Search types indexed by the glossary key of their label.
     *
     * @return array<string, string> Search types indexed by the glossary key of their label.
     */
    protected function addSearchTypesOfPlugin(
        array $searchTypes,
        OrderSearchTypeProviderPluginInterface $orderSearchTypeProviderPlugin
    ): array {
        foreach ($orderSearchTypeProviderPlugin->getSearchTypeGlossaryKeysIndexedBySearchType() as $searchType => $glossaryKey) {
            $isSearchTypeAlreadyOffered = in_array($searchType, $searchTypes, true);
            $isGlossaryKeyAlreadyUsed = array_key_exists($glossaryKey, $searchTypes);

            if ($isSearchTypeAlreadyOffered || $isGlossaryKeyAlreadyUsed) {
                continue;
            }

            $searchTypes[$glossaryKey] = $searchType;
        }

        return $searchTypes;
    }

    protected function getStoreTimezone(): ?string
    {
        return $this->currentTimezone;
    }

    protected function generateSearchTypeGlossaryKey(string $searchType): string
    {
        return sprintf('customer.order_history.search_type.%s', $searchType);
    }
}
