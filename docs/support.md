# Registration and direct support

Built by [William James Wright](https://www.williamjameswright.co.uk). See the [Customer Garage guide](https://www.williamjameswright.co.uk/magento-modules/customer-garage) for Composer setup and compatibility.

## Registration and support links

- [Register Customer Garage](https://www.williamjameswright.co.uk/magento-modules?module=customer-garage%400.1.0-beta.3#register-modules).
- [Register and request direct support](https://www.williamjameswright.co.uk/magento-modules?module=customer-garage%400.1.0-beta.3&purpose=support#register-modules).
- For several modules, repeat `module=slug@version`; omit `@version` when the installed version is unavailable. Existing single-module links using `/magento-modules/confirm-delete-actions?version=…#register-module` remain supported.

Admin links use the version Composer reports for the installed package. A manual `app/code` installation can register without a version. Prefill links contain product slugs/versions and support intent only: no email, store URL, Admin URL, installation identifier or credentials.

## From Magento Admin

Confirm Delete Actions supplies **Stores → Configuration → William James Wright → Module Registration**, visible in Default Config to authorised roles. Version 1.3.1 of Confirm Delete Actions recognises the following product.

| Website slug | Magento ID | Composer package |
| --- | --- | --- |
| `customer-garage` | `Automotive_Garage` | `will-wright1/module-garage` |

That shared registry uses Magento's `FullModuleList`, which includes registered modules even when disabled. It uses `Composer\InstalledVersions` where available and lets merchants select several modules on one website form. The shared screen needs an enabled Confirm Delete Actions installation and its registration permission. There is no new dependency from Garage to Confirm Delete Actions.

**Stores → Configuration → Catalog → Customer Garage → Registration and direct support** provides direct website links. It also links to the existing shared screen when Confirm Delete Actions is enabled and the admin role can access it. Without that screen, use the website form directly. If Garage itself is disabled, use the shared screen or website; no disabled-module page is required.

## What registration and support mean

- Public package downloads, installation and normal module operation remain ungated. There is no activation service or licence-key check. Existing proprietary software rights remain unchanged; registration does not grant a software licence.
- Registration is required for direct setup and compatibility support. Register with the first support request, or use the email previously registered. Email is required; store URL is optional. A support request requires a description.
- The existing form sends a registration/support email to William's fixed inbox only after submission. No installation telemetry is sent by the module. The form does not verify ownership of a store or authenticate an existing registration account.
- There is no new subscriber database, customer portal, automatic compatibility verification, guaranteed response time or automated update notification service. William can reply to requests by email through the existing process. Registration-only updates can be handled manually as described by the website form.
- Release notes live in [CHANGELOG.md](../CHANGELOG.md); tags and Composer releases distribute updates. Merchants deploy updates after staging checks; the module does not update itself.
- [Public issue reporting](https://github.com/will-wright1/magento-garage/issues) remains open without registration. Report reproducible bugs with Magento/PHP/theme versions and sanitised steps. Keep customer details, plates, VINs, credentials and Admin URLs out of public issues and support descriptions.

## Verification boundary

Local tests use a fake mail transport to check validation, request details and the configured inbox. Live email delivery and inbox receipt were outside the release checks.
