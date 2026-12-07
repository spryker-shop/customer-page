<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\CustomerPage\Form;

use Codeception\Test\Unit;
use SprykerShop\Yves\CustomerPage\CustomerPageDependencyProvider;
use SprykerShop\Yves\CustomerPage\Form\ForgottenPasswordForm;
use SprykerShop\Yves\CustomerPageExtension\Dependency\Plugin\CustomerForgottenPasswordFormExpanderPluginInterface;
use SprykerShopTest\Yves\CustomerPage\CustomerPageTester;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

/**
 * Auto-generated group annotations
 *
 * @group SprykerShopTest
 * @group Yves
 * @group CustomerPage
 * @group Form
 * @group ForgottenPasswordFormTest
 * Add your own group annotations below this line
 */
class ForgottenPasswordFormTest extends Unit
{
    protected const string FIELD_CAPTCHA = 'captcha';

    protected CustomerPageTester $tester;

    public function testBuildFormAddsFieldOfCustomerForgottenPasswordFormExpanderPluginAfterEmailField(): void
    {
        // Arrange
        $this->tester->setDependency(CustomerPageDependencyProvider::PLUGINS_CUSTOMER_FORGOTTEN_PASSWORD_FORM_EXPANDER, [
            $this->createCaptchaFieldExpanderPlugin(),
        ]);

        // Act
        $form = $this->createForgottenPasswordForm();

        // Assert
        $this->assertSame([ForgottenPasswordForm::FIELD_EMAIL, static::FIELD_CAPTCHA], array_keys($form->all()));
    }

    public function testBuildFormKeepsEmailFieldWhenNoCustomerForgottenPasswordFormExpanderPluginIsRegistered(): void
    {
        // Arrange
        $this->tester->setDependency(CustomerPageDependencyProvider::PLUGINS_CUSTOMER_FORGOTTEN_PASSWORD_FORM_EXPANDER, []);

        // Act
        $form = $this->createForgottenPasswordForm();

        // Assert
        $this->assertSame([ForgottenPasswordForm::FIELD_EMAIL], array_keys($form->all()));
    }

    /**
     * @return \Symfony\Component\Form\FormInterface<mixed>
     */
    protected function createForgottenPasswordForm(): FormInterface
    {
        $forgottenPasswordForm = new ForgottenPasswordForm();
        $forgottenPasswordForm->setFactory($this->tester->getFactory());

        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType($forgottenPasswordForm)
            ->getFormFactory()
            ->create(ForgottenPasswordForm::class);
    }

    protected function createCaptchaFieldExpanderPlugin(): CustomerForgottenPasswordFormExpanderPluginInterface
    {
        $customerForgottenPasswordFormExpanderPluginMock = $this->createMock(CustomerForgottenPasswordFormExpanderPluginInterface::class);
        $customerForgottenPasswordFormExpanderPluginMock->expects($this->once())
            ->method('expand')
            ->willReturnCallback(function (FormBuilderInterface $builder): FormBuilderInterface {
                return $builder->add(static::FIELD_CAPTCHA, TextType::class);
            });

        return $customerForgottenPasswordFormExpanderPluginMock;
    }
}
