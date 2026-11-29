<?php
declare(strict_types=1);

use Automotive\Garage\Model\Registration\Links;

$tests['registration links carry only the recognised garage slug and a safe installed package version'] = static function (): void {
    $links = new Links('0.1.0-beta.2');
    $registration = parse_url($links->registration());
    same('https', $registration['scheme']);
    same('www.williamjameswright.co.uk', $registration['host']);
    same('/magento-modules', $registration['path']);
    same('register-modules', $registration['fragment']);
    parse_str($registration['query'], $query);
    same(['module' => 'customer-garage@0.1.0-beta.2'], $query);
    parse_str(parse_url($links->support(), PHP_URL_QUERY), $support);
    same(['module' => 'customer-garage@0.1.0-beta.2', 'purpose' => 'support'], $support);
    same('dev-main', (new Links('dev-main'))->version());
};
$tests['unknown or unsafe package versions never inject fields or private identifiers into registration links'] = static function (): void {
    foreach (['', "1.0.0\n", '1&email=someone@example.test', 'https://admin.example/secret', str_repeat('a', 65)] as $version) {
        $links = new Links($version);
        same('', $links->version());
        parse_str(parse_url($links->registration(), PHP_URL_QUERY), $query);
        same(['module' => 'customer-garage'], $query);
    }
};
