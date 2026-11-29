<?php
declare(strict_types=1);
ob_start();

$root = $argv[1] ?? '';
if (!is_file($root . '/app/bootstrap.php') || ($argv[2] ?? '') !== '--disposable') {
    fwrite(STDERR, "Usage: php dev/brand-smoke.php /path/to/magento --disposable [/path/to/confirm-delete-actions]\n");
    exit(1);
}
require $root . '/app/bootstrap.php';
$objects = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER)->getObjectManager();
$objects->get(\Magento\Framework\App\State::class)->setAreaCode('adminhtml');
$objects->configure($objects->get(\Magento\Framework\ObjectManager\ConfigLoaderInterface::class)->load('adminhtml'));
$count = 0;
$check = static function (bool $passed, string $message) use (&$count): void {
    if (!$passed) { throw new RuntimeException($message); }
    $count++; echo 'PASS ' . $message . PHP_EOL;
};
$auth = new class implements \Magento\Framework\AuthorizationInterface {
    public bool $allowed = false;
    public function isAllowed($resource, $privilege = null) { return $this->allowed && $resource === 'ConfirmActions_MassDelete::module_registration'; }
};
$method = new ReflectionMethod(\Automotive\Garage\Block\Adminhtml\System\Config\Support::class, '_getElementHtml');
$element = $objects->create(\Magento\Framework\Data\Form\Element\Label::class);
$createBlock = static function ($manager) use ($objects, $auth) {
    return $objects->create(\Automotive\Garage\Block\Adminhtml\System\Config\Support::class, [
        'links' => new \Automotive\Garage\Model\Registration\Links('0.1.0-beta.2'),
        'modules' => $manager, 'authorization' => $auth,
    ]);
};
$override = static function (int $shared) use ($objects) {
    $config = $objects->create(\Magento\Framework\App\DeploymentConfig::class, ['overrideData' => ['modules' => [
        'ConfirmActions_MassDelete' => $shared, 'Automotive_Garage' => 0,
    ]]]);
    return $objects->create(\Magento\Framework\Module\ModuleList::class, ['config' => $config]);
};
$disabled = $override(0);
$manager = $objects->create(\Magento\Framework\Module\Manager::class, ['moduleList' => $disabled]);
$html = $method->invoke($createBlock($manager), $element);
$check(str_contains($html, 'Built by William James Wright') && str_contains($html, 'licence'),
    'Garage support field renders through real Magento Admin services with licence and registration boundaries');
$document = new DOMDocument(); @$document->loadHTML($html); $xpath = new DOMXPath($document);
$links = $xpath->query('//a[starts-with(@href,"https://www.williamjameswright.co.uk/")]');
$check($links->length === 2 && !str_contains($html, 'wjw_module_registration'),
    'Stores without the shared module get website registration/support links without a broken Admin link');
foreach ($links as $link) {
    parse_str(parse_url($link->getAttribute('href'), PHP_URL_QUERY), $query);
    $check(array_keys($query) === ['module'] || array_keys($query) === ['module', 'purpose'],
        'Outbound link contains only recognised product/version and optional support intent');
}
$config = $objects->get(\Magento\Config\Model\Config\Structure\Data::class)->get();
$check(isset($config['sections']['automotive_garage']['children']['support']['children']['links']),
    'Magento reads the new support group inside the existing Garage configuration section');
$enabledShared = $override(1);
$manager = $objects->create(\Magento\Framework\Module\Manager::class, ['moduleList' => $enabledShared]);
$auth->allowed = true;
$html = $method->invoke($createBlock($manager), $element);
$check(str_contains($html, 'wjw_module_registration'), 'An authorised role can follow the existing shared registration screen');
$auth->allowed = false;
$html = $method->invoke($createBlock($manager), $element);
$check(!str_contains($html, 'wjw_module_registration'), 'The shared Admin link is omitted when its registration permission is denied');
if (isset($argv[3])) {
    require_once rtrim($argv[3], '/') . '/Model/Registration/InstalledModules.php';
    $full = $objects->get(\Magento\Framework\Module\FullModuleList::class);
    $registered = (new \ConfirmActions\MassDelete\Model\Registration\InstalledModules($full))->getInstalled();
    $check(!$disabled->has('Automotive_Garage') && $full->has('Automotive_Garage') && isset($registered['customer-garage']),
        'Shared registry recognises Garage through FullModuleList even when an enabled-module configuration disables Garage');
}
echo $count . ' branding runtime checks passed. No form was submitted and no deployment configuration was changed.' . PHP_EOL;
