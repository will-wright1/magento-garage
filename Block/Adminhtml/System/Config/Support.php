<?php
declare(strict_types=1);

namespace Automotive\Garage\Block\Adminhtml\System\Config;

use Automotive\Garage\Model\Registration\Links;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Module\Manager;

class Support extends Field
{
    public function __construct(Context $context, private readonly Links $links,
        private readonly Manager $modules, private readonly AuthorizationInterface $authorization, array $data = [])
    {
        parent::__construct($context, $data);
    }

    protected function _getElementHtml(AbstractElement $element): string
    {
        $html = '<p>' . $this->escapeHtml(__('Built by William James Wright. Registration is required for direct setup and compatibility support. Downloads, installation and normal use have no registration gate. The proprietary licence still applies.')) . '</p>';
        $html .= sprintf('<p><a href="%s" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">%s</a> &middot; <a href="%s" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">%s</a></p>',
            $this->escapeUrl($this->links->registration()), $this->escapeHtml(__('Register modules')),
            $this->escapeUrl($this->links->support()), $this->escapeHtml(__('Request direct support')));
        if ($this->modules->isEnabled('ConfirmActions_MassDelete')
            && $this->authorization->isAllowed('ConfirmActions_MassDelete::module_registration')) {
            $html .= sprintf('<p><a href="%s">%s</a></p>',
                $this->escapeUrl($this->getUrl('adminhtml/system_config/edit', ['section' => 'wjw_module_registration'])),
                $this->escapeHtml(__('Open the shared Module Registration screen (Default Config)')));
        }
        return $html . '<p>' . $this->escapeHtml(__('The website asks for email, optional store URL and a description for support. Nothing is sent until you submit that form. Do not include Admin URLs, credentials or customer data.')) . '</p>';
    }
}
