# Package Skeleton Laravel Livewire

This repository is a customized Laravel package skeleton based on the excellent [Spatie Laravel Package Skeleton](https://github.com/spatie/package-skeleton-laravel).

It is designed to provide a convenient starting point for developing Laravel packages, with additional support and tooling for Livewire, Blade components, and Workbench.

> This is a customized version of Spatie's Laravel Package Skeleton with additional features and development tools.

## Package Manager

This template is designed to work with [Laravel Package Manager](https://github.com/abolaradev/package-manager), which provides a set of Artisan commands and development tools to manage and streamline package development.

Install the Package Manager using Composer:

```bash
composer require abolaradev/package-manager
```

Once installed, you can use Package Manager's Artisan commands to manage and automate various aspects of your package development workflow.

## Customizations

This skeleton keeps the original structure and workflow of Spatie's package skeleton while adding several features specifically for Laravel package development.

### What's Included

* **Package Routes**
  Added support for defining and loading package routes.

* **Livewire Support**
  Added Livewire as a package dependency and registered a dedicated Livewire view namespace.

* **Blade Component Support**
  Added Blade component namespace registration for package view-based components.

* **Customized `SkeletonServiceProvider`**
  Rewritten and extended the package service provider to handle package routes, views, Livewire components, Blade components, publishing, and other package-specific functionality.

* **Workbench Integration**
  Added a Workbench environment for developing and testing the package inside a Laravel application.

* **`abolaradev` CLI**
  Added a custom CLI helper that acts as an alias for `vendor/bin/testbench`, making it easier to run Artisan commands inside the Workbench. Such as:

  ```bash
  php abolaradev src:make:collection MyCollection
  ```

* **Package Component Scaffolding**
  Added custom commands for generating Livewire components, Livewire layouts, and view-based Blade components directly inside the package.

* **Workbench Component Scaffolding**
  Added support for creating package components directly inside the Workbench by using the `--workbench` or `-w` option.

* **Documentation Directory**
  Added the `make:docs` command for creating a `docs` directory in the package root. This directory can be used to store screenshots and other package documentation.

* **Automatic README Generation**
  Added support for generating the final package `README.md` from `README_PACKAGE.md` during the configuration process.

* **Package Assets**
  Added support for creating, linking, generating Tailwind scripts, and publishing package assets.

* **Helper Functions**
  Added support for easily creating and registering package helper functions.

The goal is to provide a package skeleton that preserves the simplicity of the original Spatie template while offering a more convenient development workflow for packages that use Livewire and Blade components.

## Getting Started

Follow these steps to create a new Laravel package using this skeleton.

### 1. Create a new repository

Click the "Use this template" button at the top of this repository.

Then select "Create a new repository" and create a new repository for your package.

### 2. Clone the repository

Clone the newly created repository to your local machine:

```bash
git clone https://github.com/your-username/your-package.git
```

Then navigate into the package directory:

```bash
cd your-package
```

### 3. Configure the package

Run the configuration script:

```bash
php configure.php
```

The script will ask for the required information and replace the placeholders throughout the package.

To see all available options:

```bash
php configure.php --help
```

### 4. Start creating your package

That's it! Your package is now ready for development.

Have fun creating your Laravel package. 🚀



## Installation

You can install the package via Composer:

```bash
composer require :vendor_slug/:package_slug
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag=":package_slug-migrations"
```

Then run the migrations:

```bash
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag=":package_slug-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using:

```bash
php artisan vendor:publish --tag=":package_slug-views"
```

## Usage

```php
$variable = new VendorName\Skeleton();

echo $variable->echoPhrase('Hello, VendorName!');
```

## Testing

Run the test suite with:

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) for information on how to report security vulnerabilities.

## Credits

* [Abolaradev](https://github.com/abolaradev)
* [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
