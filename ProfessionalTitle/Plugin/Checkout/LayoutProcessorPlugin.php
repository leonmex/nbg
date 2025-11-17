<?php
declare(strict_types=1);

namespace Nbg\ProfessionalTitle\Plugin\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor;

class LayoutProcessorPlugin
{
    /**
     * Add professional_title field to shipping address.
     *
     * @param LayoutProcessor $subject
     * @param array $jsLayout
     * @return array
     */
    public function afterProcess(LayoutProcessor $subject, array $jsLayout): array
    {
        $path = [
            'components', 'checkout', 'children', 'steps', 'children', 'shipping-step',
            'children', 'shippingAddress', 'children', 'shipping-address-fieldset', 'children'
        ];

        $container =& $jsLayout;
        foreach ($path as $key) {
            if (!isset($container[$key])) {
                return $jsLayout;
            }
            $container =& $container[$key];
        }

        $fieldConfig = [
            'component' => 'Magento_Ui/js/form/element/abstract',
            'config' => [
                'customScope' => 'shippingAddress',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/input',
                'id' => 'professional_title',
            ],
            'dataScope' => 'shippingAddress.professional_title',
            'label' => __('Professional title'),
            'provider' => 'checkoutProvider',
            'sortOrder' => 35,
            'validation' => [],
            'visible' => true,
        ];

        $reordered = [];
        foreach ($container as $fieldCode => $config) {
            $reordered[$fieldCode] = $config;
            if ($fieldCode === 'lastname') {
                $reordered['professional_title'] = $fieldConfig;
            }
        }

        $container = $reordered;

        return $jsLayout;
    }
}
