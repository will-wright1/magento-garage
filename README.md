# Magento Customer Garage

Built by William James Wright. [Customer Garage setup guide](https://www.williamjameswright.co.uk/magento-modules/customer-garage) · [Merchant guide](docs/merchant-guide.md) · [Public issues](https://github.com/will-wright1/magento-garage/issues).

A standalone Magento 2 module with customer garages, structured vehicle selection, merchant-managed product fitment, and vehicle-specific shopping results. Customers can save multiple vehicles, edit or remove them, select a vehicle and set a default.

**Beta release:** intended for staging evaluation. Complete the [target-store acceptance checks](docs/testing.md#target-store-acceptance-checks) before deploying to a live merchant store.

UK and US specification markets are supported. Plate and VIN entry remain manual, with no DVLA, VIN decoding or external lookup service. Merchants define the available makes, models, model years and variants, and map products to those vehicle definitions. Customers can keep free-text vehicles or match them to the catalogue to shop for compatible products.

## Package and platform

- Magento module: `Automotive_Garage`.
- Composer package: `will-wright1/module-garage`.
- Source repository: [will-wright1/magento-garage](https://github.com/will-wright1/magento-garage).
- Designed for Magento Open Source / Adobe Commerce 2.4 installations using a supported PHP 8.2–8.5 combination. Composer constraints do not replace platform compatibility testing.
- Account management has a server-rendered manual-entry fallback. The cascading catalogue selector uses Magento's RequireJS initializer and targets Luma/custom Magento storefronts. Hyvä needs a selector adapter; its compatibility has not been verified.
- Licence: proprietary, all rights reserved. Public source availability does not make this an open-source package. See [LICENSE](LICENSE).

## Install the beta with Composer

From the Magento root:

```sh
composer require will-wright1/module-garage:0.1.0-beta.3
bin/magento module:enable Automotive_Garage
bin/magento setup:upgrade
bin/magento cache:clean
```

For an existing Composer installation, the same `composer require` command upgrades the module. Follow the store's usual DI compilation and static-content deployment process. Review the [admin role setup](docs/merchant-guide.md#manage-customer-garages) after upgrading.

The published package resolves through Packagist with no additional module repository configuration. Magento itself still needs its normal Composer repositories, dependencies and credentials. Install on staging first, then run the deployment commands appropriate to the store, for example:

```sh
bin/magento setup:di:compile
bin/magento setup:static-content:deploy en_GB en_US
bin/magento cache:clean
```

Deploy the locales actually used by the store. For a manual `app/code` installation, update that copy instead of adding a second Composer installation. Back up the database and code before an upgrade; retain the schema whitelist when deploying.

**Verification scope:** Magento Open Source 2.4.9 with PHP 8.5.9, MariaDB 11.8, OpenSearch 3.2 and Luma has runtime evidence. PHP behaviour checks run across 8.2–8.5; they do not establish runtime support for every Magento/PHP combination. Adobe Commerce, Hyvä, other Magento versions and production caching still need target-store acceptance testing. See [the validation record](docs/testing.md).

## Install for development

Copy this repository's contents into `app/code/Automotive/Garage` in an existing Magento application. From the Magento root:

```sh
bin/magento module:enable Automotive_Garage
bin/magento setup:upgrade
bin/magento cache:clean
```

Follow your normal DI compilation and static-content deployment steps for the deployment mode.

For Composer development, place the checkout inside your Magento application, for example `packages/will-wright1/module-garage`, then run:

```sh
composer config repositories.automotive-garage path packages/will-wright1/module-garage
composer require will-wright1/module-garage:@dev
bin/magento module:enable Automotive_Garage
bin/magento setup:upgrade
bin/magento cache:clean
```

Install using one method only; an additional `app/code` copy would register the module twice.

## Customer experience

Open **My Account → My Garage**, or `/garage/account/index`. A static My Garage header link appears on themes exposing Magento's `header.links` block. Guests are directed to sign in.

- Make and model are required. US-specification vehicles also require model year. Plate entry defaults to required for UK registrations and optional for US plates; merchants can override this per store view. VIN/chassis number and nickname are optional.
- UK registrations are uppercased and spaces/hyphens removed for comparison: `ab12 cde` becomes `AB12CDE`. Their display text is preserved. US plates retain spacing and hyphens, accept up to 20 supported characters, and require an issuing state/jurisdiction when provided. These checks do not verify legal plate issuance.
- The first vehicle becomes both default and selected. Adding another vehicle preserves those choices.
- Selection persists in the customer account across devices and sign-ins until changed. Default is a separate fallback preference.
- Removing the selected vehicle selects the remaining default. Removing the default makes the oldest remaining vehicle the new default. Removing the last vehicle leaves an empty garage.
- Duplicate plates are rejected within the same account, issuing country and jurisdiction. Multiple plate-free vehicles are allowed. VIN/chassis duplicates are also account-scoped. Different accounts may save the same identifiers.
- The default limit is 50 vehicles per account. A merchant integration module can change the `maxVehicles` DI argument.
- Vehicles follow Magento's customer-account sharing rules. Independent Magento installations do not share records.
- UK catalogue selection uses make → model → model year → specification; US selection uses model year → make → model → specification. Vehicle specification market and plate country are independent, including imported vehicles. Canonical details are resolved on the server; submitted make/model labels cannot override a selected definition.
- Existing free-text vehicle records survive schema upgrades. Use Edit to match them to a catalogue definition. They are not automatically matched by similar names.
- **Shop for this vehicle** selects an owned, mapped vehicle and opens `/garage/shop/index`. Products explicitly mapped to that definition and products marked universal for its market (or explicitly both markets) are included. Unknown products are excluded. Products retain Magento's store, visibility, enabled-status and stock filtering.

## Merchant setup

Open **Catalog → Garage Vehicles & Fitment**. The admin role needs the `Automotive_Garage::manage` permission.

1. Create one vehicle definition for each market, model year and variant, with a globally unique stable vehicle code. Optional structured fields record generation, trim, engine, fuel, steering, cab/body, drivetrain, transmission, wheelbase and bed length.
2. Load a product by SKU and assign one or more vehicle codes, or explicitly mark it as universal for GB, US or both markets.
3. Import larger datasets using the documented CSV formats. Each file is processed in a transaction. Fitment imports replace mappings for the included SKUs; other SKUs remain untouched.
4. Match a saved customer vehicle and use its Shop button to see the results.

Configure default market, plate country, plate requirement and badge style under **Stores → Configuration → Catalog → Customer Garage**. Defaults apply only to new records. Use Magento store-view locales `en_GB` and `en_US` for British/American wording.

See the [merchant guide](docs/merchant-guide.md) for examples and migration notes. No sample fitment data is automatically installed.

## Customer garage administration

Open **Customers → Customer Garages** to search saved vehicles by customer name/email, registration, make, model or nickname, with website and specification-market filters. Open a customer's garage to see all saved vehicles, catalogue links, masked VINs and selected/default preferences. Existing customer records also have a **Customer Garage** tab with a summary and a link to the garage, including empty garages.

Grant **View Customer Garages** (`Automotive_Garage::customer_view`) for read-only access. Grant **Manage Customer Garages** (`Automotive_Garage::customer_manage`) as well to add/edit/delete vehicles, link an enabled catalogue code and change default/selected vehicles. These permissions are independent of vehicle-catalogue management. Full VINs are available only in a manager's vehicle edit form. Changes apply directly to the customer account and reuse customer ownership, uniqueness, limits and transaction rules.

Admin entry uses the customer's account-creation store view for garage defaults and plate policy, falling back to the customer's website default store if necessary. Administrative changes are logged with administrator/customer/vehicle IDs and operation, without registration or VIN values. See the [admin guide](docs/merchant-guide.md#manage-customer-garages) for role setup and operational details.

## Data and security

Dedicated tables store customer vehicles, canonical vehicle definitions, explicit product rules and product-to-vehicle mappings. This module does not modify core files or product attributes. Customer deletion cascades to garage records. Product deletion removes its fitment records.

All storefront writes use POST, validate the form key and obtain customer identity from the signed-in session. Reads and mutations are scoped to the owner. Submitted data cannot assign customer IDs or preference flags. User text is escaped when rendered.

The garage account and shopping results pages are uncacheable. Global header markup contains no personal data. The optional private `garage` customer-data section contains only the signed-in customer's vehicles and an empty response for guests. The public selector endpoint returns vehicle definitions only.

Mutations run in a transaction with a customer-row lock, including when the garage is empty. This serialises writes per customer to protect the account limit and single-default/single-selection invariants. Database unique constraints additionally protect account/jurisdiction/plate and account/VIN pairs. Empty identifiers are stored as NULL, permitting multiple vehicles without identifiers. Full VINs are excluded from the browser customer-data section.

## Extension points

Inject `Automotive\Garage\Model\Garage` for `getList`, `get`, `getSelected`, `save`, `delete`, `select` and `setDefault`. Obtain customer IDs from trusted authenticated context, never submitted input. `save` accepts registration, make, model, optional model year, variant and nickname. Supplying `vehicle_type_id` resolves the canonical vehicle details on the server. An optional separate vehicle ID updates an owned record.

Additional inputs are `vehicle_market` (`GB`/`US`), `registration_country` (`GB`/`US`), `registration_region`, `vin` and `vin_format` (`standard`/`legacy`). New records use store defaults when market/country are omitted. Edits preserve omitted market/jurisdiction choices; supply the full editable field set to retain the other values. `SettingsInterface` exposes the configured defaults and plate policy.

`Automotive\Garage\Api\VehicleStorageInterface` isolates persistence and `VehicleTypeProviderInterface` supplies available canonical definitions. These are internal PHP interfaces, not public REST APIs. Registration providers can later resolve a vehicle to the same market-qualified canonical definition IDs. ACES/PIES adapters and licensed reference datasets are not included.

Luma integrations can read `Magento_Customer/js/customer-data`'s `garage` section. Keep registration numbers out of shared full-page-cache HTML. A dynamic header vehicle dropdown is outside this first release.

## Validation

These checks run without a Magento installation:

```sh
php dev/validate.php
php Test/run.php
composer validate --strict --no-check-publish
npm ci --prefix dev/js
npm test --prefix dev/js
```

The standalone PHP tests use persistence doubles and evaluate the production account template with block/escaping doubles. Selector tests execute the production JavaScript in jsdom, including asynchronous response races and error handling. Database and HTTP integration tests are provided in `Test/Integration`. See [testing and release checks](docs/testing.md) for the validation status and remaining runtime checks.

## Beta distribution

The current beta is `0.1.0-beta.3`, available on [Packagist](https://packagist.org/packages/will-wright1/module-garage). Use the Composer instructions above to install or upgrade.

Complete the target-store acceptance checks before a live deployment. A Packagist listing distributes Composer metadata; it does not grant permissions beyond the proprietary licence. Follow your normal DI compilation and static-content deployment steps.

## Registration, direct support and updates

Package downloads, installation and normal module operation have no registration or activation gate. The proprietary [licence](LICENSE) still applies; registration does not grant additional software rights.

For direct setup and compatibility support, [open the shared support form](https://www.williamjameswright.co.uk/magento-modules?module=customer-garage%400.1.0-beta.3&purpose=support#register-modules). Registration is required for this direct service. You can register with your first support request, or use the email you registered previously. Email is required, store URL is optional, and support requests need a description. Do not send Admin URLs, credentials, plates, VINs or customer details.

In Garage, open **Stores → Configuration → Catalog → Customer Garage → Registration and direct support** in Default Config. Confirm Delete Actions 1.3.1 also lists Garage under **Stores → Configuration → William James Wright → Module Registration**. If the shared Admin screen is unavailable, use the website form directly.

The form sends details only when you submit it. Registration and support requests reach William through the existing website email service. William replies by email. Future updates are published as GitHub tags and Packagist versions; merchants review release notes and deploy through Composer. [Public bug reports](https://github.com/will-wright1/magento-garage/issues) remain available without registration. See [support details](docs/support.md).
