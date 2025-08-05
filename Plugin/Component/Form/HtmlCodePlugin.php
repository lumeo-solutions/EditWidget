<?php
/**
 * @description This plugin is used to add new configurations to the HtmlCode component
 * @author Cedrick Plante
 * @copyright 2024 Lumeo
 */

declare(strict_types=1);

namespace Lumeo\EditWidget\Plugin\Component\Form;

use Magento\Backend\Model\UrlInterface as BackendUrlInterface;
use Magento\PageBuilder\Component\Form\HtmlCode;

class HtmlCodePlugin
{
    /**
     * @param BackendUrlInterface $backendUrl
     */
    public function __construct(private readonly BackendUrlInterface $backendUrl)
    {
    }

    /**
     * @param HtmlCode $subject
     * @return void
     */
    public function afterPrepare(HtmlCode $subject): void
    {
        $config = $subject->getData('config');

        $config['editWidgetUrl'] = $this->backendUrl->getUrl(
            'editwidget/widget/edit'
        );

        $subject->setData('config', $config);
    }
}
