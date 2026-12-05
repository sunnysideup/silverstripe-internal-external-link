# Silverstripe internal external link module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-internal-external-link.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-internal-external-link)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-internal-external-link/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-internal-external-link/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-internal-external-link/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-internal-external-link?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/internal-external-link/version)](https://packagist.org/packages/sunnysideup/internal-external-link)
[![License](https://poser.pugx.org/sunnysideup/internal-external-link/license)](https://packagist.org/packages/sunnysideup/internal-external-link)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/internal-external-link/d/monthly)](https://packagist.org/packages/sunnysideup/internal-external-link)


## TL;DR

Add as extension to any class ...

```php
myClass extends DataObject
{
    private static $extensions = [
        Sunnysideup\InternalExternalLink\Extensions\InternalExternalLinkExtension:class
    ];
}
```

### Outstanding issues (Silverstripe 6 review)

- `src/Extensions/InternalExternalLinkExtension.php`: CMS toggle JavaScript uses inline jQuery via `Requirements::customScript` and was not verified against the CMS 6 admin UI (minor).
- `src/Extensions/InternalExternalLinkExtension.php`: uses optional `sunnysideup/email-address-database-field` and `sunnysideup/phone-field` (guarded by `class_exists`); not in `composer.json` (minor).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/internal-external-link
```

### Configuration



In the `_config` folder you will find the `internal-external-link.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `internal-external-link.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
