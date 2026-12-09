<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\CustomerPage;

use Spryker\Service\Http\HttpServiceInterface;
use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;
use Spryker\Yves\Kernel\Plugin\Pimple;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToCustomerClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToProductBundleClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToQuoteClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToSalesClientAdapter;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToSecurityBlockerClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToSessionClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToShipmentClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToShipmentClientInterface;
use SprykerShop\Yves\CustomerPage\Dependency\Client\CustomerPageToStoreClientBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Service\CustomerPageToCustomerServiceBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Service\CustomerPageToCustomerServiceInterface;
use SprykerShop\Yves\CustomerPage\Dependency\Service\CustomerPageToShipmentServiceBridge;
use SprykerShop\Yves\CustomerPage\Dependency\Service\CustomerPageToUtilValidateServiceBridge;
use SprykerShop\Yves\CustomerPage\Plugin\AuthenticationHandler;
use SprykerShop\Yves\CustomerPage\Plugin\GuestCheckoutAuthenticationHandlerPlugin;
use SprykerShop\Yves\CustomerPage\Plugin\LoginCheckoutAuthenticationHandlerPlugin;
use SprykerShop\Yves\CustomerPage\Plugin\RegistrationCheckoutAuthenticationHandlerPlugin;

/**
 * @method \SprykerShop\Yves\CustomerPage\CustomerPageConfig getConfig()
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 */
class CustomerPageDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const CLIENT_STORE = 'CLIENT_STORE';

    /**
     * @var string
     */
    public const CLIENT_CUSTOMER = 'CLIENT_CUSTOMER';

    /**
     * @var string
     */
    public const CLIENT_SALES = 'CLIENT_SALES';

    /**
     * @var string
     */
    public const CLIENT_SHIPMENT = 'CLIENT_SHIPMENT';

    /**
     * @var string
     */
    public const CLIENT_PRODUCT_BUNDLE = 'CLIENT_PRODUCT_BUNDLE';

    /**
     * @var string
     */
    public const CLIENT_QUOTE = 'CLIENT_QUOTE';

    /**
     * @var string
     */
    public const CLIENT_SECURITY_BLOCKER = 'CLIENT_SECURITY_BLOCKER';

    /**
     * @var string
     */
    public const PLUGINS_PRE_AUTH_USER_CHECK = 'PLUGINS_PRE_AUTH_USER_CHECK';

    /**
     * @var string
     */
    public const PLUGIN_AFTER_CUSTOMER_AUTHENTICATION_SUCCESS = 'PLUGIN_AFTER_CUSTOMER_AUTHENTICATION_SUCCESS';

    /**
     * @var string
     */
    public const PLUGIN_AFTER_LOGIN_CUSTOMER_REDIRECT = 'PLUGIN_AFTER_LOGIN_CUSTOMER_REDIRECT';

    /**
     * @deprecated Will be removed without replacement.
     *
     * @var string
     */
    public const PLUGIN_APPLICATION = 'PLUGIN_APPLICATION';

    /**
     * @var string
     */
    public const PLUGIN_AUTHENTICATION_HANDLER = 'PLUGIN_AUTHENTICATION_HANDLER';

    /**
     * @var string
     */
    public const PLUGIN_CUSTOMER_MENU_ITEM_WIDGETS = 'PLUGIN_CUSTOMER_MENU_ITEM_WIDGETS';

    /**
     * @var string
     */
    public const PLUGIN_CUSTOMER_ORDER_LIST_WIDGETS = 'PLUGIN_CUSTOMER_ORDER_LIST_WIDGETS';

    /**
     * @var string
     */
    public const PLUGIN_CUSTOMER_ORDER_VIEW_WIDGETS = 'PLUGIN_CUSTOMER_ORDER_VIEW_WIDGETS';

    /**
     * @var string
     */
    public const PLUGIN_CUSTOMER_OVERVIEW_WIDGETS = 'PLUGIN_CUSTOMER_OVERVIEW_WIDGETS';

    /**
     * @var string
     */
    public const PLUGIN_GUEST_AUTHENTICATION_HANDLER = 'PLUGIN_GUEST_AUTHENTICATION_HANDLER';

    /**
     * @var string
     */
    public const PLUGIN_LOGIN_AUTHENTICATION_HANDLER = 'PLUGIN_LOGIN_AUTHENTICATION_HANDLER';

    /**
     * @var string
     */
    public const PLUGIN_PRE_REGISTRATION_CUSTOMER_TRANSFER_EXPANDER = 'PLUGIN_PRE_REGISTRATION_CUSTOMER_TRANSFER_EXPANDER';

    /**
     * @var string
     */
    public const PLUGIN_REGISTRATION_AUTHENTICATION_HANDLER = 'PLUGIN_REGISTRATION_AUTHENTICATION_HANDLER';

    /**
     * @var string
     */
    public const PLUGINS_CHECKOUT_ADDRESS_STEP_PRE_GROUP_ITEMS_BY_SHIPMENT = 'PLUGINS_CHECKOUT_ADDRESS_STEP_PRE_GROUP_ITEMS_BY_SHIPMENT';

    /**
     * @var string
     */
    public const PLUGINS_CUSTOMER_AUTHENTICATION_HANDLER = 'PLUGINS_CUSTOMER_AUTHENTICATION_HANDLER';

    /**
     * @var string
     */
    public const SERVICE_CUSTOMER = 'SERVICE_CUSTOMER';

    /**
     * @var string
     */
    public const SERVICE_SHIPMENT = 'SERVICE_SHIPMENT';

    /**
     * @var string
     */
    public const SERVICE_UTIL_VALIDATE = 'SERVICE_UTIL_VALIDATE';

    /**
     * @deprecated Use {@link \SprykerShop\Yves\CustomerPage\CustomerPageDependencyProvider::SERVICE_FLASH_MESSENGER} instead.
     *
     * @var string
     */
    public const FLASH_MESSENGER = 'FLASH_MESSENGER';

    /**
     * @var string
     */
    public const PLUGINS_ORDER_SEARCH_FORM_EXPANDER = 'PLUGINS_ORDER_SEARCH_FORM_EXPANDER';

    /**
     * @var string
     */
    public const PLUGINS_ORDER_SEARCH_FORM_HANDLER = 'PLUGINS_ORDER_SEARCH_FORM_HANDLER';

    public const string PLUGINS_ORDER_SEARCH_TYPE_PROVIDER = 'PLUGINS_ORDER_SEARCH_TYPE_PROVIDER';

    /**
     * @uses \Spryker\Yves\Messenger\Plugin\Application\FlashMessengerApplicationPlugin::SERVICE_FLASH_MESSENGER
     *
     * @var string
     */
    public const SERVICE_FLASH_MESSENGER = 'flash_messenger';

    /**
     * @uses \Spryker\Yves\Security\Plugin\Application\SecurityApplicationPlugin::SERVICE_SECURITY_TOKEN_STORAGE
     *
     * @var string
     */
    public const SERVICE_SECURITY_TOKEN_STORAGE = 'security.token_storage';

    /**
     * @uses \Spryker\Yves\Router\Plugin\Application\RouterApplicationPlugin::SERVICE_ROUTER
     *
     * @var string
     */
    public const SERVICE_ROUTER = 'routers';

    /**
     * @uses \Spryker\Yves\Http\Plugin\Application\HttpApplicationPlugin::SERVICE_REQUEST_STACK
     *
     * @var string
     */
    public const SERVICE_REQUEST_STACK = 'request_stack';

    /**
     * @uses \Spryker\Yves\Locale\Plugin\Application\LocaleApplicationPlugin::SERVICE_LOCALE
     *
     * @var string
     */
    public const SERVICE_LOCALE = 'locale';

    /**
     * @var string
     */
    public const TIMEZONE_CURRENT = 'TIMEZONE_CURRENT';

    /**
     * @var string
     */
    public const SERVICE_TIMEZONE = 'SERVICE_TIMEZONE';

    /**
     * @var string
     */
    public const PLUGINS_CHECKOUT_ADDRESS_COLLECTION_FORM_EXPANDER = 'PLUGINS_CHECKOUT_ADDRESS_COLLECTION_FORM_EXPANDER';

    /**
     * @var string
     */
    public const PLUGINS_CHECKOUT_MULTI_SHIPPING_ADDRESSES_FORM_EXPANDER = 'PLUGINS_CHECKOUT_MULTI_SHIPPING_ADDRESSES_FORM_EXPANDER';

    /**
     * @var string
     */
    public const CLIENT_SESSION = 'CLIENT_SESSION';

    public const string SERVICE_HTTP = 'SERVICE_HTTP';

    public const string PLUGINS_OAUTH_CUSTOMER_CLIENT_STRATEGY = 'PLUGINS_OAUTH_CUSTOMER_CLIENT_STRATEGY';

    public const string PLUGINS_CUSTOMER_AUTHENTICATION_LINK = 'PLUGINS_CUSTOMER_AUTHENTICATION_LINK';

    public const string CLIENT_ZED_REQUEST = 'CLIENT_ZED_REQUEST';

    public const string PLUGINS_CUSTOMER_LOGIN_FORM_EXPANDER = 'PLUGINS_CUSTOMER_LOGIN_FORM_EXPANDER';

    public const string PLUGINS_CUSTOMER_FORGOTTEN_PASSWORD_FORM_EXPANDER = 'PLUGINS_CUSTOMER_FORGOTTEN_PASSWORD_FORM_EXPANDER';

    public function provideDependencies(Container $container): Container
    {
        $container = $this->addCustomerClient($container);
        $container = $this->addProductBundleClient($container);
        $container = $this->addSalesClient($container);
        $container = $this->addShipmentClient($container);
        $container = $this->addQuoteClient($container);
        $container = $this->addApplication($container);
        $container = $this->addAuthenticationHandlerPlugin($container);
        $container = $this->addLoginCheckoutAuthenticationHandlerPlugin($container);
        $container = $this->addGuestCheckoutAuthenticationHandlerPlugin($container);
        $container = $this->addRegistrationCheckoutAuthenticationHandlerPlugin($container);
        $container = $this->addFlashMessenger($container);
        $container = $this->addSecurityTokenStorage($container);
        $container = $this->addRouter($container);
        $container = $this->addLocale($container);
        $container = $this->addRequestStack($container);
        $container = $this->addStoreClient($container);
        $container = $this->addCustomerOverviewWidgetPlugins($container);
        $container = $this->addCustomerOrderListWidgetPlugins($container);
        $container = $this->addCustomerOrderViewWidgetPlugins($container);
        $container = $this->addCustomerMenuItemWidgetPlugins($container);
        $container = $this->addUtilValidateService($container);
        $container = $this->addPreRegistrationCustomerTransferExpanderPlugins($container);
        $container = $this->addAfterLoginCustomerRedirectPlugins($container);
        $container = $this->addAfterCustomerAuthenticationSuccessPlugins($container);
        $container = $this->addShipmentService($container);
        $container = $this->addCustomerService($container);
        $container = $this->addCheckoutAddressStepPreGroupItemsByShipmentPlugins($container);
        $container = $this->addOrderSearchFormExpanderPlugins($container);
        $container = $this->addOrderSearchFormHandlerPlugins($container);
        $container = $this->addOrderSearchTypeProviderPlugins($container);
        $container = $this->addCurrentTimezone($container);
        $container = $this->addPreAuthUserCheckPlugins($container);
        $container = $this->addCheckoutAddressCollectionFormExpanderPlugins($container);
        $container = $this->addCheckoutMultiShippingAddressesFormExpanderPlugins($container);
        $container = $this->addSecurityBlockerClient($container);
        $container = $this->addCustomerAuthenticationHandlerPlugins($container);
        $container = $this->addSessionClient($container);
        $container = $this->addHttpService($container);
        $container = $this->addOauthCustomerClientStrategyPlugins($container);
        $container = $this->addCustomerAuthenticationLinkPlugins($container);
        $container = $this->addZedRequestClient($container);
        $container = $this->addCustomerLoginFormExpanderPlugins($container);
        $container = $this->addCustomerForgottenPasswordFormExpanderPlugins($container);

        return $container;
    }

    protected function addSecurityBlockerClient(Container $container): Container
    {
        $container->set(static::CLIENT_SECURITY_BLOCKER, function (Container $container) {
            return new CustomerPageToSecurityBlockerClientBridge($container->getLocator()->securityBlocker()->client());
        });

        return $container;
    }

    /**
     * @deprecated Will be removed without replacement.
     *
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \Spryker\Yves\Kernel\Container
     */
    protected function addApplication(Container $container): Container
    {
        $container->set(static::PLUGIN_APPLICATION, function () {
            $pimplePlugin = new Pimple();

            return $pimplePlugin->getApplication();
        });

        return $container;
    }

    protected function addAuthenticationHandlerPlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_AUTHENTICATION_HANDLER, function () {
            return new AuthenticationHandler();
        });

        return $container;
    }

    protected function addLoginCheckoutAuthenticationHandlerPlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_LOGIN_AUTHENTICATION_HANDLER, function () {
            return new LoginCheckoutAuthenticationHandlerPlugin();
        });

        return $container;
    }

    protected function addGuestCheckoutAuthenticationHandlerPlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_GUEST_AUTHENTICATION_HANDLER, function () {
            return new GuestCheckoutAuthenticationHandlerPlugin();
        });

        return $container;
    }

    protected function addRegistrationCheckoutAuthenticationHandlerPlugin(Container $container): Container
    {
        $container->set(static::PLUGIN_REGISTRATION_AUTHENTICATION_HANDLER, function () {
            return new RegistrationCheckoutAuthenticationHandlerPlugin();
        });

        return $container;
    }

    protected function addFlashMessenger(Container $container): Container
    {
        $container->set(static::SERVICE_FLASH_MESSENGER, function (Container $container) {
            return $container->getApplicationService('flash_messenger');
        });

        return $container;
    }

    protected function addSecurityTokenStorage(Container $container): Container
    {
        $container->set(static::SERVICE_SECURITY_TOKEN_STORAGE, function (Container $container) {
            return $container->getApplicationService(static::SERVICE_SECURITY_TOKEN_STORAGE);
        });

        return $container;
    }

    protected function addRouter(Container $container): Container
    {
        $container->set(static::SERVICE_ROUTER, function (Container $container) {
            return $container->getApplicationService(static::SERVICE_ROUTER);
        });

        return $container;
    }

    protected function addLocale(Container $container): Container
    {
        $container->set(static::SERVICE_LOCALE, function (Container $container) {
            return $container->getApplicationService(static::SERVICE_LOCALE);
        });

        return $container;
    }

    protected function addRequestStack(Container $container): Container
    {
        $container->set(static::SERVICE_REQUEST_STACK, function (Container $container) {
            return $container->getApplicationService(static::SERVICE_REQUEST_STACK);
        });

        return $container;
    }

    protected function addCustomerClient(Container $container): Container
    {
        $container->set(static::CLIENT_CUSTOMER, function (Container $container) {
            return new CustomerPageToCustomerClientBridge($container->getLocator()->customer()->client());
        });

        return $container;
    }

    protected function addQuoteClient(Container $container): Container
    {
        $container->set(static::CLIENT_QUOTE, function (Container $container) {
            return new CustomerPageToQuoteClientBridge($container->getLocator()->quote()->client());
        });

        return $container;
    }

    protected function addSalesClient(Container $container): Container
    {
        $container->set(static::CLIENT_SALES, function (Container $container) {
            return new CustomerPageToSalesClientAdapter($container->getLocator()->sales()->client());
        });

        return $container;
    }

    protected function addProductBundleClient(Container $container): Container
    {
        $container->set(static::CLIENT_PRODUCT_BUNDLE, function (Container $container) {
            return new CustomerPageToProductBundleClientBridge($container->getLocator()->productBundle()->client());
        });

        return $container;
    }

    protected function addCustomerOverviewWidgetPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_CUSTOMER_OVERVIEW_WIDGETS, function () {
            return $this->getCustomerOverviewWidgetPlugins();
        });

        return $container;
    }

    protected function addCustomerOrderListWidgetPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_CUSTOMER_ORDER_LIST_WIDGETS, function () {
            return $this->getCustomerOrderListWidgetPlugins();
        });

        return $container;
    }

    protected function addCustomerOrderViewWidgetPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_CUSTOMER_ORDER_VIEW_WIDGETS, function () {
            return $this->getCustomerOrderViewWidgetPlugins();
        });

        return $container;
    }

    protected function addCustomerMenuItemWidgetPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_CUSTOMER_MENU_ITEM_WIDGETS, function () {
            return $this->getCustomerMenuItemWidgetPlugins();
        });

        return $container;
    }

    protected function addUtilValidateService(Container $container): Container
    {
        $container->set(static::SERVICE_UTIL_VALIDATE, function (Container $container) {
            return new CustomerPageToUtilValidateServiceBridge($container->getLocator()->utilValidate()->service());
        });

        return $container;
    }

    protected function addPreRegistrationCustomerTransferExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_PRE_REGISTRATION_CUSTOMER_TRANSFER_EXPANDER, function () {
            return $this->getPreRegistrationCustomerTransferExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\PreRegistrationCustomerTransferExpanderPluginInterface>
     */
    protected function getPreRegistrationCustomerTransferExpanderPlugins(): array
    {
        return [];
    }

    protected function addAfterLoginCustomerRedirectPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_AFTER_LOGIN_CUSTOMER_REDIRECT, function () {
            return $this->getAfterLoginCustomerRedirectPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerRedirectStrategyPluginInterface>
     */
    protected function getAfterLoginCustomerRedirectPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    protected function getCustomerOrderListWidgetPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    protected function getCustomerOrderViewWidgetPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    protected function getCustomerMenuItemWidgetPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<string>
     */
    protected function getCustomerOverviewWidgetPlugins(): array
    {
        return [];
    }

    protected function addAfterCustomerAuthenticationSuccessPlugins(Container $container): Container
    {
        $container->set(static::PLUGIN_AFTER_CUSTOMER_AUTHENTICATION_SUCCESS, function () {
            return $this->getAfterCustomerAuthenticationSuccessPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\AfterCustomerAuthenticationSuccessPluginInterface>
     */
    protected function getAfterCustomerAuthenticationSuccessPlugins(): array
    {
        return [];
    }

    protected function addPreAuthUserCheckPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRE_AUTH_USER_CHECK, function () {
            return $this->getPreAuthUserCheckPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\PreAuthUserCheckPluginInterface>
     */
    protected function getPreAuthUserCheckPlugins(): array
    {
        return [];
    }

    protected function addShipmentService(Container $container): Container
    {
        $container->set(static::SERVICE_SHIPMENT, function (Container $container) {
            return new CustomerPageToShipmentServiceBridge($container->getLocator()->shipment()->service());
        });

        return $container;
    }

    protected function addCustomerService(Container $container): Container
    {
        $container->set(static::SERVICE_CUSTOMER, function (Container $container): CustomerPageToCustomerServiceInterface {
            return new CustomerPageToCustomerServiceBridge($container->getLocator()->customer()->service());
        });

        return $container;
    }

    protected function addShipmentClient(Container $container): Container
    {
        $container->set(static::CLIENT_SHIPMENT, function (Container $container): CustomerPageToShipmentClientInterface {
            return new CustomerPageToShipmentClientBridge($container->getLocator()->shipment()->client());
        });

        return $container;
    }

    protected function addCheckoutAddressStepPreGroupItemsByShipmentPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CHECKOUT_ADDRESS_STEP_PRE_GROUP_ITEMS_BY_SHIPMENT, function () {
            return $this->getCheckoutAddressStepPreGroupItemsByShipmentPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CheckoutAddressStepPreGroupItemsByShipmentPluginInterface>
     */
    protected function getCheckoutAddressStepPreGroupItemsByShipmentPlugins(): array
    {
        return [];
    }

    protected function addOrderSearchFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_ORDER_SEARCH_FORM_EXPANDER, function () {
            return $this->getOrderSearchFormExpanderPlugins();
        });

        return $container;
    }

    protected function addOrderSearchFormHandlerPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_ORDER_SEARCH_FORM_HANDLER, function () {
            return $this->getOrderSearchFormHandlerPlugins();
        });

        return $container;
    }

    protected function addOrderSearchTypeProviderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_ORDER_SEARCH_TYPE_PROVIDER, function () {
            return $this->getOrderSearchTypeProviderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchTypeProviderPluginInterface>
     */
    protected function getOrderSearchTypeProviderPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchFormExpanderPluginInterface>
     */
    protected function getOrderSearchFormExpanderPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OrderSearchFormHandlerPluginInterface>
     */
    protected function getOrderSearchFormHandlerPlugins(): array
    {
        return [];
    }

    protected function addCurrentTimezone(Container $container): Container
    {
        $container->set(static::TIMEZONE_CURRENT, function (Container $container) {
            if ($container->hasApplicationService(static::SERVICE_TIMEZONE)) {
                return $container->getApplicationService(static::SERVICE_TIMEZONE);
            }

            return $this->getStoreCurrentTimezone($container);
        });

        return $container;
    }

    /**
     * @deprecated Use {@link \SprykerShop\Yves\CustomerPage\CustomerPageDependencyProvider::SERVICE_TIMEZONE} instead.
     *
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return string|null
     */
    protected function getStoreCurrentTimezone(Container $container): ?string
    {
        return $container->get(static::CLIENT_STORE)->getCurrentStore()->getTimezone();
    }

    protected function addStoreClient(Container $container): Container
    {
        $container->set(static::CLIENT_STORE, function (Container $container) {
            return new CustomerPageToStoreClientBridge(
                $container->getLocator()->store()->client(),
            );
        });

        return $container;
    }

    protected function addCheckoutAddressCollectionFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CHECKOUT_ADDRESS_COLLECTION_FORM_EXPANDER, function () {
            return $this->getCheckoutAddressCollectionFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CheckoutAddressCollectionFormExpanderPluginInterface>
     */
    protected function getCheckoutAddressCollectionFormExpanderPlugins(): array
    {
        return [];
    }

    protected function addCheckoutMultiShippingAddressesFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CHECKOUT_MULTI_SHIPPING_ADDRESSES_FORM_EXPANDER, function () {
            return $this->getCheckoutMultiShippingAddressesFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CheckoutMultiShippingAddressesFormExpanderPluginInterface>
     */
    protected function getCheckoutMultiShippingAddressesFormExpanderPlugins(): array
    {
        return [];
    }

    protected function addCustomerAuthenticationHandlerPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_AUTHENTICATION_HANDLER, function () {
            return $this->getCustomerAuthenticationHandlerPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\AuthenticationHandlerPluginInterface>
     */
    protected function getCustomerAuthenticationHandlerPlugins(): array
    {
        return [];
    }

    /**
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \Spryker\Yves\Kernel\Container
     */
    protected function addSessionClient(Container $container)
    {
        $container->set(static::CLIENT_SESSION, function () use ($container) {
            return new CustomerPageToSessionClientBridge(
                $container->getLocator()->session()->client(),
            );
        });

        return $container;
    }

    protected function addHttpService(Container $container): Container
    {
        $container->set(static::SERVICE_HTTP, function (Container $container): HttpServiceInterface {
            return $container->getLocator()->http()->service();
        });

        return $container;
    }

    protected function addOauthCustomerClientStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_OAUTH_CUSTOMER_CLIENT_STRATEGY, function () {
            return $this->getOauthCustomerClientStrategyPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\OauthCustomerClientStrategyPluginInterface>
     */
    protected function getOauthCustomerClientStrategyPlugins(): array
    {
        return [];
    }

    protected function addCustomerAuthenticationLinkPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_AUTHENTICATION_LINK, function () {
            return $this->getCustomerAuthenticationLinkPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerAuthenticationLinkPluginInterface>
     */
    protected function getCustomerAuthenticationLinkPlugins(): array
    {
        return [];
    }

    protected function addZedRequestClient(Container $container): Container
    {
        $container->set(static::CLIENT_ZED_REQUEST, function (Container $container) {
            return $container->getLocator()->zedRequest()->client();
        });

        return $container;
    }

    protected function addCustomerLoginFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_LOGIN_FORM_EXPANDER, function () {
            return $this->getCustomerLoginFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerLoginFormExpanderPluginInterface>
     */
    protected function getCustomerLoginFormExpanderPlugins(): array
    {
        return [];
    }

    protected function addCustomerForgottenPasswordFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_FORGOTTEN_PASSWORD_FORM_EXPANDER, function () {
            return $this->getCustomerForgottenPasswordFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerForgottenPasswordFormExpanderPluginInterface>
     */
    protected function getCustomerForgottenPasswordFormExpanderPlugins(): array
    {
        return [];
    }
}
