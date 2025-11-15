<?php
declare(strict_types=1);

namespace Nbg\OrderComment\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class CopyToOrderObserver implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();
        $quote = $observer->getEvent()->getQuote();
        if ($order && $quote) {
            $order->setData('nbg_order_comment', (string)$quote->getData('nbg_order_comment'));
        }
    }
}

