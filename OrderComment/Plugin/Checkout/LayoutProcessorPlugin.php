<?php
declare(strict_types=1);

namespace Nbg\OrderComment\Plugin\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor;
use Magento\Store\Model\StoreManagerInterface;
use Nbg\OrderComment\Model\Config;

class LayoutProcessorPlugin
{
    private Config $config;
    private StoreManagerInterface $storeManager;

    public function __construct(Config $config, StoreManagerInterface $storeManager)
    {
        $this->config = $config;
        $this->storeManager = $storeManager;
    }

    public function afterProcess(LayoutProcessor $subject, array $jsLayout): array
    {
        $storeId = (int)$this->storeManager->getStore()->getId();
        if (!$this->config->isEnabled($storeId)) {
            return $jsLayout;
        }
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

        $container['nbg_order_comment'] = [
            'component' => 'Magento_Ui/js/form/element/textarea',
            'config' => [
                'customScope' => 'shippingAddress.extension_attributes',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/textarea',
                'id' => 'nbg_order_comment',
                'rows' => 3,
            ],
            'dataScope' => 'shippingAddress.extension_attributes.nbg_order_comment',
            'label' => __('New Order Comment'),
            'provider' => 'checkoutProvider',
            'sortOrder' => 250,
            'validation' => [
                'required-entry' => true
            ],
            'visible' => true,
        ];

        return $jsLayout;
    }
}
