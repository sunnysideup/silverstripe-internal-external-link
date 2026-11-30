# tl;dr

Add as extension to any class ...

```php
myClass extends DataObject
{
    private static $extensions = [
        Sunnysideup\InternalExternalLink\Extensions\InternalExternalLinkExtension:class
    ];
}
```

## Outstanding issues (Silverstripe 6 review)

- `src/Extensions/InternalExternalLinkExtension.php`: CMS toggle JavaScript uses inline jQuery via `Requirements::customScript` and was not verified against the CMS 6 admin UI (minor).
- `src/Extensions/InternalExternalLinkExtension.php`: uses optional `sunnysideup/email-address-database-field` and `sunnysideup/phone-field` (guarded by `class_exists`); not in `composer.json` (minor).
