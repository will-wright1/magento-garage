<?php
declare(strict_types=1);

namespace Automotive\Garage\Model\Registration;

use Composer\InstalledVersions;

/** Only a recognised product slug and a safe package version leave the installation. */
class Links
{
    public const CATALOGUE = 'https://www.williamjameswright.co.uk/magento-modules';
    public const PACKAGE = 'will-wright1/module-garage';
    public const SLUG = 'customer-garage';

    public function __construct(private readonly ?string $installedVersion = null)
    {
    }

    public function version(): string
    {
        $version = $this->installedVersion;
        if ($version === null && class_exists(InstalledVersions::class) && InstalledVersions::isInstalled(self::PACKAGE)) {
            $version = InstalledVersions::getPrettyVersion(self::PACKAGE);
        }
        return is_string($version) && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._+-]{0,63}\z/', $version) ? $version : '';
    }

    public function registration(): string
    {
        return $this->url(false);
    }

    public function support(): string
    {
        return $this->url(true);
    }

    private function url(bool $support): string
    {
        $version = $this->version();
        return self::CATALOGUE . '?module=' . rawurlencode(self::SLUG . ($version === '' ? '' : '@' . $version))
            . ($support ? '&purpose=support' : '') . '#register-modules';
    }
}
