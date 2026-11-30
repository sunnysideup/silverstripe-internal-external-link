<?php

namespace Sunnysideup\InternalExternalLink\Extensions;

use Sunnysideup\EmailAddressDatabaseField\Model\Fieldtypes\EmailAddress;
use Sunnysideup\PhoneField\Model\Fieldtypes\PhoneField;
use Page;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\File;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TreeDropdownField;

use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBField;
use SilverStripe\View\Requirements;

class InternalExternalLinkExtension extends Extension
{
    private static $casting = [
        'MyLink' => 'Varchar',
    ];

    private static $db = [
        'LinkType' => "Enum('Internal,External,DownloadFile,Email,Phone', 'Internal')",
        'ExternalLink' => 'Varchar(255)',
    ];

    private static $has_one = [
        'InternalLink' => Page::class,
        'DownloadFile' => File::class,
    ];

    private static $owns = [
        'DownloadFile',
    ];

    /**
     * use the $fieldNameAppendix if you have multiple fields.
     *
     * @param string $fieldNameAppendix - optional
     */
    public function MyLink($fieldNameAppendix = ''): ?string
    {
        return $this->getOwner()->getMyLink($fieldNameAppendix);
    }

    /**
     * use the $fieldNameAppendix if you have multiple fields.
     *
     * @param string $fieldNameAppendix - optional
     */
    public function getMyLink(?string $fieldNameAppendix = ''): ?string
    {
        $linkTypeFieldName = 'LinkType' . $fieldNameAppendix;

        $InternalLinkMethodName = 'InternalLink' . $fieldNameAppendix;
        $internalLinkFieldName = $InternalLinkMethodName . 'ID';

        $downloadLinkMethodName = 'DownloadFile' . $fieldNameAppendix;
        $downloadLinkFieldName = $downloadLinkMethodName . 'ID';

        $externalLinkFieldName = 'ExternalLink' . $fieldNameAppendix;
        if ('Internal' === $this->getOwner()->{$linkTypeFieldName} && $this->getOwner()->{$internalLinkFieldName}) {
            $obj = $this->getOwner()->{$InternalLinkMethodName}();
            if ($obj) {
                return $obj->Link();
            }
        } elseif ('DownloadFile' === $this->getOwner()->{$linkTypeFieldName} && $this->getOwner()->{$downloadLinkFieldName}) {
            $obj = $this->getOwner()->{$downloadLinkMethodName}();
            if ($obj) {
                return $obj->Link();
            }
        } elseif ($this->getOwner()->{$externalLinkFieldName}) {
            if ('External' === $this->getOwner()->{$linkTypeFieldName}) {
                $url = DBField::create_field('Varchar', $this->getOwner()->{$externalLinkFieldName})->url();
                if (! preg_match('#^https?://#i', $url)) {
                    return null;
                }

                return $url;
            }

            if ('Email' === $this->getOwner()->{$linkTypeFieldName}) {
                $val = $this->getOwner()->{$externalLinkFieldName};
                if (class_exists(EmailAddress::class)) {
                    $val = DBField::create_field('EmailAddress', $val)->HiddenEmailAddress()->RAW();
                }

                return 'mailto:' . $val;
            }

            if ('Phone' === $this->getOwner()->{$linkTypeFieldName}) {
                $val = $this->getOwner()->{$externalLinkFieldName};
                if (class_exists(PhoneField::class)) {
                    $val = DBField::create_field('PhoneField', $this->getOwner()->{$externalLinkFieldName})->IntlFormat()->Raw();
                }

                return 'callto:' . $val;
            }
        }

        return null;
    }

    public function updateCMSFields(FieldList $fields)
    {
        $fieldNameAppendici = $this->getFieldNameAppendici();
        foreach ($fieldNameAppendici as $appendix) {
            $linkTypeClass = 'LinkType' . $appendix . '_' . random_int(0, 999999);
            $internalClass = 'InternalLink' . $appendix . 'ID_' . random_int(0, 999999);
            $externalClass = 'ExternalLink' . $appendix . '_' . random_int(0, 999999);
            $downloadFileClass = 'DownloadFile' . $appendix . '_' . random_int(0, 999999);

            $js = <<<js
                var el = this;
                const val = jQuery('.{$linkTypeClass}').find('.form-check-input:checked').val();
                const internaLinkHolder = jQuery('.{$internalClass}');
                const externaLinkHolder = jQuery('.{$externalClass}');
                const downloadLinkHolder = jQuery('.{$downloadFileClass}');
                if (val === 'Internal') {
                    internaLinkHolder.show();
                    externaLinkHolder.hide();
                    downloadLinkHolder.hide();
                } else if(val === 'External' || val === 'Phone' || val === 'Email') {
                    internaLinkHolder.hide();
                    externaLinkHolder.show();
                    downloadLinkHolder.hide();
                } else if(val === 'DownloadFile') {
                    internaLinkHolder.hide();
                    externaLinkHolder.hide();
                    downloadLinkHolder.show();
                } else {
                    internaLinkHolder.show();
                    externaLinkHolder.show();
                    downloadLinkHolder.show();
                }

js;
            Requirements::customScript(
                '
                const ' . $linkTypeClass . 'fx = function() {
                    ' . $js . '
                }
                jQuery(".' . $linkTypeClass . ' input").on("change click", ' . $linkTypeClass . 'fx());
                window.setInterval(
                    function() {
                        ' . $linkTypeClass . 'fx();
                    },
                    700
                )',
                $linkTypeClass
            );
            $fields->removeByName([
                'LinkType' . $appendix,
                'InternalLink' . $appendix . 'ID',
                'DownloadFile' . $appendix,
                'ExternalLink' . $appendix,
            ]);
            // $fields->insertBefore(new Tab('Links', 'Links'), 'Settings');
            $fields->addFieldsToTab(
                'Root.Links',
                [
                    HeaderField::create(
                        'Link-Details-Heading' . $appendix,
                        'Link'
                    ),

                    OptionsetField::create(
                        'LinkType' . $appendix,
                        'Link Type ' . $appendix,
                        $this->getOwner()->dbObject('LinkType')->enumValues()
                    )
                        ->setAttribute('onchange', $js)
                        ->setAttribute('onclick', $js)
                        ->addExtraClass($linkTypeClass),

                    TreeDropdownField::create(
                        'InternalLink' . $appendix . 'ID',
                        'Internal Link ' . $appendix,
                        Page::class
                    )
                        ->addExtraClass($internalClass),

                    TextField::create(
                        'ExternalLink' . $appendix,
                        'External Link / Email / Phone'
                    )
                        ->addExtraClass($externalClass),

                    UploadField::create(
                        'DownloadFile' . $appendix,
                        'Download File ' . $appendix
                    )
                        ->addExtraClass($downloadFileClass),
                ]
            );
            Requirements::customScript(
                'window.setTimeout(
                    function() {
                        jQuery(\'input[name="LinkType' . $appendix . '"]\').change();
                    }
                    , 500
                )',
                'InternalExternalLinkKickStart' . $appendix
            );
        }
    }

    protected function getFieldNameAppendici(): array
    {
        if ($this->getOwner()->hasMethod('getFieldNameAppendiciMore')) {
            return $this->getOwner()->getFieldNameAppendiciMore();
        }

        // we need an empty string here ...
        return [
            '',
        ];
    }
}
