<?php
/**
 * @description This controller, push data in post response allowing reusability of existing widget block,
 * pass data to block, and render the layout.
 * @author Cedrick Plante
 * @copyright 2024 Lumeo
 */

declare(strict_types=1);

namespace Lumeo\EditWidget\Controller\Adminhtml\Widget;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Serialize\SerializerInterface;

class Edit extends Action implements HttpPostActionInterface
{
    /**
     * @param RequestInterface $request
     * @param Http $http
     * @param SerializerInterface $serializer
     * @param Context $context
     */
    public function __construct(
        protected RequestInterface $request,
        protected Http $http,
        protected SerializerInterface $serializer,
        Context $context
    ) {
        parent::__construct($context);
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        $data = $this->request->getParams();

        $postData = $this->http->getPost();
        $postData->set('widget', $this->serializer->serialize([
            'widget_type' => $data['type'] ?? '',
            'values' => $data['values'] ?? $data
        ]));

        try{
            $this->_view->loadLayout();
            $optionsBlock = $this->_view->getLayout()->getBlock('wysiwyg_widget_options');

            if (isset($data['type'])) {
                $optionsBlock->setWidgetType($data['type']);
                $optionsBlock->setWidgetValues($data);
            }

            $this->_view->renderLayout();
        }
        catch (\Exception $e){
            $result = ['error' => true, 'message' => $e->getMessage()];
            $this->getResponse()->representJson($this->serializer->serialize($result));
        }
    }
}
