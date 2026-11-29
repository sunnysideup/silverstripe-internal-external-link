# Final review

## Fixed
- `src/Extensions/InternalExternalLinkExtension.php`: `$casting` changed from `public static` to `private static` so it works as Silverstripe config.
- `composer.json`: added `silverstripe/cms` ^6.0 and `silverstripe/asset-admin` ^3.0, which the code uses (`Page`, `UploadField`).

## ⚠️ Upgrade work still to do
- `src/Extensions/InternalExternalLinkExtension.php`: the extension is not applied to any class in `_config/config.yml`; projects must add it themselves (unchanged behaviour).
