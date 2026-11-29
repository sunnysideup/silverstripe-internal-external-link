# Upgrading `sunnysideup/internal-external-link` to Silverstripe CMS 6

## Requirements

⚠️ BREAKING CHANGE: Silverstripe 4 and 5 are no longer supported.

| Package | Before | After |
|---|---|---|
| `silverstripe/framework` | `^4.0 \|\| ^5.0` | `^6.0` |
| `silverstripe/cms` | not required | `^6.0` (new) |
| `silverstripe/asset-admin` | not required | `^3.0` (new) |

- Update your project to Silverstripe CMS 6 before requiring this module version.
- `silverstripe/cms` and `silverstripe/asset-admin` are now explicit dependencies, because the extension uses `Page` and `UploadField`. Projects that do not install CMS or asset-admin cannot use this module.

## `InternalExternalLinkExtension`

### Base class changed

⚠️ BREAKING CHANGE: `Sunnysideup\InternalExternalLink\Extensions\InternalExternalLinkExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`.

- Remove any code that depends on the class being a `DataExtension`, such as `instanceof DataExtension` checks or subclasses that call `DataExtension`-only methods.
- Subclasses and method signatures must be compatible with `Extension`.

**🚨 CRITICAL REVIEW REQUIRED: the extension still declares `$db`, `$has_one` and `$owns` (`LinkType`, `ExternalLink`, `InternalLink`, `DownloadFile`). After upgrading, run `dev/build?flush=1` and check that these columns and relations still exist on every class that uses the extension. Check that `updateCMSFields` still adds the Links tab. If the fields are missing, switch the base class back to `DataExtension`.**

**🚨 CRITICAL REVIEW REQUIRED: the extension still reads `$this->owner`. Review this against the `Extension` API in your installed framework 6.x version. If `$owner` is not available, replace it with `$this->getOwner()`.**

### `$casting` visibility

⚠️ BREAKING CHANGE: `$casting` changed from `public static` to `private static`, so Silverstripe reads it as config.

- Remove any code that reads `InternalExternalLinkExtension::$casting` directly.
- To change the casting, override it with YAML config.

## Manual follow-up

**🚨 CRITICAL REVIEW REQUIRED: this module does not apply the extension to any class (`_config/config.yml` is empty). Add it yourself, as before. For example:**

```yaml
My\Namespace\MyDataObject:
  extensions:
    - Sunnysideup\InternalExternalLink\Extensions\InternalExternalLinkExtension
```

**🚨 CRITICAL REVIEW REQUIRED: the CMS field JavaScript still uses jQuery inline scripts via `Requirements::customScript`. It is unchanged in this upgrade and was not verified against the CMS 6 admin UI. Test the Link Type toggle (show or hide of the internal, external and download fields) in the CMS.**

## Housekeeping

- `composer.json`: `"suggested"` changed from `{}` to `[]`. No action needed.
- `.agents/` added to `.gitignore`. No action needed.
