<?php
declare(strict_types=1);

namespace Nbg\OrderComment\Plugin\Checkout;

use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Api\ShippingInformationManagementInterface;
use Magento\Framework\Exception\InputException;
use Magento\Quote\Api\CartRepositoryInterface;
use Nbg\OrderComment\Model\Config;
use Nbg\OrderComment\Model\Sanitizer;

class ShippingInformationManagementPlugin
{
    private CartRepositoryInterface $cartRepository;
    private Config $config;
    private Sanitizer $sanitizer;

    public function __construct(CartRepositoryInterface $cartRepository, Config $config, Sanitizer $sanitizer)
    {
        $this->cartRepository = $cartRepository;
        $this->config = $config;
        $this->sanitizer = $sanitizer;
    }

    /**
     * Validate and persist order comment on quote before saving shipping info.
     *
     * @param ShippingInformationManagementInterface $subject
     * @param int $cartId
     * @param ShippingInformationInterface $addressInformation
     * @throws InputException
     */
    public function beforeSaveAddressInformation(
        ShippingInformationManagementInterface $subject,
        $cartId,
        ShippingInformationInterface $addressInformation
    ): void {
        $quote = $this->cartRepository->getActive((int)$cartId);
        $storeId = (int)$quote->getStoreId();

        // Read only from shipping address extension attributes (module has no top-level ShippingInformationInterface attribute)
        $addr = $addressInformation->getShippingAddress();
        $addrExt = $addr ? $addr->getExtensionAttributes() : null;
        $comment = '';
        if ($addrExt && method_exists($addrExt, 'getNbgOrderComment')) {
            $comment = (string)($addrExt->getNbgOrderComment() ?? '');
        }

        // Normalize and sanitize before any checks (global sanitizer)
        $comment = $this->sanitizer->sanitize($comment, 2000);

        if (!$this->config->isEnabled($storeId)) {
            if (trim($comment) !== '') {
                $quote->setData('nbg_order_comment', $comment);
                $this->cartRepository->save($quote);
            }
            return;
        }

        if ($comment === '') {
            throw new InputException(__('Please enter an order comment.'));
        }

        $quote->setData('nbg_order_comment', $comment);
        $this->cartRepository->save($quote);
    }

}
