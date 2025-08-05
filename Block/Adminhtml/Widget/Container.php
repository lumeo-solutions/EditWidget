<?php
/**
 * @description This block build the widget toolbar, and give access to some request data to the template.
 * @author Cedrick Plante
 * @copyright 2024 Lumeo
 */

namespace Lumeo\EditWidget\Block\Adminhtml\Widget;

use Magento\Backend\Block\Widget\Button\ButtonList;
use Magento\Backend\Block\Widget\Button\Item as ButtonItem;
use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Block\Template;
use \Magento\Backend\Block\Widget\Button\ToolbarInterface;

class Container extends Template
{
    protected ButtonList $buttonList;
    protected ToolbarInterface $toolbar;

    public function __construct(Context $context, Array $data = [])
    {
        $this->buttonList = $context->getButtonList();
        $this->toolbar = $context->getButtonToolbar();

        $this->buttonList->add(
            'widget_edit_cancel',
            [
                'label' => __('Cancel'),
                'class' => 'reset',
                'type' => 'button'
            ],
            -1
        );

        $this->buttonList->add(
            'widget_edit_update',
            [
                'label' => __('Update Widget'),
                'class' => 'save primary',
                'type' => 'submit'
            ],
            1
        );

        parent::__construct($context, $data);
    }

    protected function _prepareLayout():self
    {
        $this->toolbar->pushButtons($this, $this->buttonList);
        return parent::_prepareLayout();
    }


    public function getButtonsHtml($region = null): string
    {
        $out = '';
        foreach ($this->buttonList->getItems() as $buttons) {
            /** @var ButtonItem $item */
            foreach ($buttons as $item) {
                if ($region && $region != $item->getRegion()) {
                    continue;
                }
                $out .= $this->getChildHtml($item->getButtonKey());
            }
        }
        return $out;
    }

    public function getBuildWidgetUrl(): string
    {
        return $this->getUrl('adminhtml/widget/buildWidget');
    }

    public function getInputTargetId(): string{
        return $this->getRequest()->getParam('field_id');
    }

    public function getWidgetType(): string
    {
        return $this->getRequest()->getParam('type');
    }

    public function getCursorStart(): string
    {
        return $this->getRequest()->getParam('cursor_start');
    }

    public function getCursorEnd(): string
    {
        return $this->getRequest()->getParam('cursor_end');
    }

    public function canRender(): bool{
        return true;
    }
}
