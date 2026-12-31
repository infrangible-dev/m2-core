# Changelog

## 5.0.14

### Added

- `Model\ValueMatcher` compares the values of an entity with the value of a condition, with the operators of the rules
  of Magento. It supports several values of multiselect attributes and compares numbers regardless of their decimals.
- `Model\TextTemplate` builds a text from a template with placeholders like `{{name}}` and optional sections in square
  brackets.
- `Model\Config\Source\Agreement` lists the agreements of the checkout for a setting.

## 5.0.13

### Added

- `Controller\Adminhtml\ImageUpload` is a base class of admin controllers for the image uploader of a form,
  `Model\ImageUploader` saves the images in the media directory, and `Helper\MediaImage` converts them between the
  database and the form. The address is not stored, so the images are independent of the domain of the shop.

## 5.0.12

### Fixed

- `Helper\Customer::loadCustomerGroup()` loads the customer group with the resource of customer groups. Before, it
  used the resource of customers and loaded the customer with the ID of the group, so the group had no code, for
  example in the customer group column of grids of Infrangible Backend Widget, which stayed empty.

## 5.0.11

### Fixed

- `Helper\Csv::readFile()` reads lines of any length. Before, lines longer than 4096 characters were split into
  several rows, for example rows with long descriptions.

## 5.0.10

### Fixed

- `Helper\Export::getCurrentAttributeValues()` loads the values of the given store also with a given product or
  category collection. Before, such a collection loaded the values of its current store, the default store view, so
  imports compared admin values with the values of the store view and saved unchanged values again.

## 5.0.9

### Fixed

- `Helper\Attribute` returns the labels of multiselect attributes with a source model (Magento's default for
  multiselect attributes) instead of `null`, for example in `getProductAttributeValue()`: the value of the selected
  options was compared as a whole with each option. The labels are in the order of the options.

## 5.0.8

### Fixed

- The button of `Block\Adminhtml\System\Config\Form\AjaxButton` sends its request with POST instead of GET, so that
  the entered settings it sends, for example the password of an SMTP server for a test email, no longer end up in the
  URL and in the logs of web servers.

## 5.0.7

### Changed

- `Helper\Cart` sets the values of quote item options with `setData('value', …)`, `Helper\Product` reads the
  attribute ID of configurable attributes with `getAttributeId()` and their product attribute with
  `getData('product_attribute')`, instead of magic methods. A configurable attribute without product attribute is
  skipped instead of failing.

## 5.0.6

### Changed

- Supports PHP 8.1 again, like Magento 2.4.6: the Adobe Commerce Marketplace requires modules to allow every PHP
  version of the Magento versions they support.
- The JavaScript follows the ESLint rules of the Magento coding standard, which the Marketplace checks as well;
  the behavior is unchanged.

### Added

- `Helper\Layer` with the layer of the current product list (`getLayer()`) and its applied filters
  (`getActiveFilters()`), for modules that show or count the applied filters of the layered navigation.

## 5.0.5

### Changed

- Removed an unused import from `Controller\Adminhtml\Json`.

## 5.0.4

### Fixed

- The data of products (`Helper\Export::getProductsData()`) can be read again: URL rewrites of products without
  category failed with "Could not convert value: NULL to int", because `fewedev/base` 2.4 throws for null. Sitemaps and
  product feeds of every store with products were affected.
- CMS pages and blocks without "is_active" in the import data are active, instead of failing the import.

## 5.0.3

### Fixed

- Shipping methods and payment methods without a title are listed with an empty title in the source models; before,
  their title was the text "NULL". Empty settings of the configuration button (label, URL, data fields) no longer
  become "NULL" either.

### Changed

- Requires `fewedev/base` 2.4.1 for `Variables::stringValueOrDefault()`, which replaces the private conversion of the
  attribute helper.
- Every use of a deprecated Magento API documents why it is needed; suppressions without deprecated code are removed.

## 5.0.2

### Added

- Translations of all texts (labels of the source models, error messages) into 24 locales.

## 5.0.1

### Changed

- Requires `infrangible/m2-foundation` 3.0, the module that presents Infrangible in the Magento admin.

## 5.0.0

### Security

- The admin controllers based on `Infrangible\Core\Controller\Adminhtml\Json` and `Ajax` extended the frontend action
  class, so Magento did not check the admin login and the ACL for them. They are now admin actions
  (`Magento\Backend\App\Action`).

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.2 or newer. Magento 2.2 to 2.4.5 and PHP 7.1 to 8.1 are no longer
  supported; use version 4.x for these.
- Controllers based on `Json` or `Ajax` have to get a `Magento\Backend\App\Action\Context` instead of a
  `Magento\Framework\App\Action\Context`, and should set the ACL resource in the constant `ADMIN_RESOURCE` (default:
  `Magento_Backend::admin`, every logged-in admin user).
- All class properties have native types. Classes that extend classes of this module and redeclare their properties
  have to declare the same types.
- Magento_Review, Magento_CheckoutAgreements, Magento_CatalogRule, Magento_ConfigurableProduct, Magento_Bundle and
  Magento_Inventory are optional (`suggest`). Their classes are no longer injected, which changes the constructors of
  `Helper\Review`, `Helper\Agreement`, `Helper\Product` and `Model\Config\Source\Operator`.
- Further constructor changes: `Helper\Csv` and `Helper\Files` get the Magento file driver, `Helper\Config` the Magento
  file driver instead of `FeWeDev\Base\Files`, `Helper\Carrier` and `Model\Config\Source\Payment\ActiveMethods`
  `FeWeDev\Base\Variables`, `Console\Command\Execution` the area list and the object manager config loader;
  `Model\Config\Source\Carrier\Active` no longer gets the store helper.
- Requires `fewedev/base` 2.4.
- `Helper\Source::getSourceItemFactory()`, `getSourceItemResourceFactory()` and `getSourceItemCollectionFactory()` are
  removed: Magento does not generate factories of optional modules during compilation. Use `newSourceItem()`,
  `saveSourceItem()` and `getSourceItemCollection()` instead.
- Methods throw specific exceptions instead of `Exception`, for example `CouldNotSaveException` and
  `CouldNotDeleteException` in `Helper\Database`, `NoSuchEntityException` in `Helper\Attribute`,
  `FileSystemException` and `InvalidArgumentException` in `Helper\Config` and `Helper\Csv`. They extend `Exception`,
  so existing `catch (Exception)` blocks still work.
- Methods have native parameter and return types and complete PHPDoc, including array types. Subclasses that
  override them have to declare compatible types.
- Constructors use constructor property promotion, private properties that are only set in the constructor are
  `readonly`. Constructor parameters are named like their properties, which matters for named arguments and
  `di.xml` arguments: `Helper\Csv` `$modelsHelper` is now `$variables` and `$logger` is now `$logging`,
  `Helper\Setup`, `Helper\Stores` and `Model\Config\Source\Payment\ActiveMethods` `$arrayHelper` is now `$arrays`,
  `Helper\Url` `$frontendUrl` is now `$url`.
- `Helper\Product::getParentIds()` with `$maintainAssociation` returns the parent ids by child id, like
  `getChildIds()`, instead of a list of `1`.

### Fixed

- `Helper\Category::getEntityIds()` joined the wrong tables and ordered by columns that do not exist.
- `Helper\Category::getChildEntityIds()` returned the cached result of another store.
- `Helper\Config`: exported configuration could not be imported again (scopes `website`/`store` instead of
  `websites`/`stores`), and numeric field keys failed on import.
- `Helper\Export`: store values of gallery images were joined on the wrong column, the stock filter of simple products
  used the wrong table, the bestseller rating was cached for all stores, missing children were added as `null`.
- `Helper\Csv` did not skip blank lines and failed on rows with more columns than the header.
- `Helper\Product`: `getTypes()` always failed, the tier prices and MSRP of configurable products were taken from the
  parent instead of the simple product, `getParentIds()` and `getWebsiteIds()` ran the query on the default connection
  instead of the given one.
- `Helper\Attribute`: the cache of attribute values did not work, and adding an option did not update it.
- `Helper\Source` looked up products by id instead of SKU and failed in production mode, because it used generated
  factories by name.
- `Helper\Stores`: `getLocale()` always failed, `import()` and `export()` failed with store ids from Magento,
  `removeConfigValue()` did not quote the path.
- `Helper\Seo`, `Database::isQueryLogging()`: properties were read before they were set.
- `Helper\Carrier::getActiveCarriers()` read the carriers of all stores from the configuration of the current store.
- `Helper\Cms`: the import methods returned XML elements instead of identifiers.
- `Helper\Cart::addItemCustomOptions()` failed for options without value.
- `Helper\Setup::addAttributeToSetAndGroup()` always returned `false`.
- The source models of category attributes (`Attribute\Category`, `Attribute\CategoryAttributeCode`) failed with a
  `TypeError`.
- `Model\Config\Source\Payment\ActiveMethods` added the label of a group to the labels of all following groups.
- `Model\Config\Source\Carrier\Method\Active` labelled all methods of a carrier without name with the carrier code.
- `Block\Adminhtml\System\Config\Form\AjaxButton` failed without `button_label` or `button_url`, and the button
  template did not escape its output.
- The help texts of `config:decrypt --key` and `config:export-json --file` described the wrong command.

### Added

- `Helper\Instances::createInstance()` and `getSharedInstance()` create objects of classes of optional modules,
  typed for static analysis.
- Unit tests for the helpers with logic of their own (instances, registry, CSV, configuration import and export,
  carriers), the JSON responses and access checks of the Ajax admin controllers, the encryptor and the source models
  of payment methods and shipping methods.
- PHPCS (Magento2 coding standard) and PHPStan (level 9) configuration.
- GitHub Actions pipeline that runs the checks with Magento 2.4.6 to 2.4.9 and releases new versions when they pass.
- Documentation in the README.
