<?php
declare(strict_types=1);

namespace Nbg\OrderComment\Block\Adminhtml\Order\View;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order as OrderModel;

class Comment extends Template
{
    protected $_template = 'Nbg_OrderComment::order/comment.phtml';

    private OrderRepositoryInterface $orderRepository;
    private ?OrderModel $order = null;

    public function __construct(Context $context, OrderRepositoryInterface $orderRepository, array $data = [])
    {
        parent::__construct($context, $data);
        $this->orderRepository = $orderRepository;
    }

    public function getOrder(): ?OrderModel
    {
        if ($this->order !== null) {
            return $this->order;
        }
        $orderId = (int)$this->getRequest()->getParam('order_id');
        if ($orderId) {
            try {
                /** @var OrderModel $order */
                $order = $this->orderRepository->get($orderId);
                $this->order = $order;
                return $this->order;
            } catch (NoSuchEntityException $e) {
                $this->order = null;
                throw $e;
            }
        }
        return null;
    }

    public function getOrderComment(): string
    {
        $order = $this->getOrder();
        if (!$order instanceof OrderModel) {
            return '';
        }
        return (string)$order->getData('nbg_order_comment');
    }
}
