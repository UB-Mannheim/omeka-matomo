<?php
    $siteTitle = option('site_title');
    $domain = parse_url(absolute_url('/'), PHP_URL_HOST);
    $view = get_view();

    // Options:
    $matomoURL = get_option('matomoURL');
    $matomoSiteId = get_option('matomoSiteId');
    $trackingAllSubdomains = get_option('trackingAllSubdomains');
    $trackingGroupByDomain = get_option('trackingGroupByDomain');
    $trackingAllAliases = get_option('trackingAllAliases');
    $trackingNoscript = get_option('trackingNoscript');
    $trackingDoNotTrack = get_option('trackingDoNotTrack');
    $trackingDisableCookies = get_option('trackingDisableCookies');
    $trackingRequireConsentForCampaignTracking = get_option('trackingRequireConsentForCampaignTracking');
?>

<div class="field">
    <div><h2>Main Options</h2></div>
    <div><p>These options are mandatory and must be set.</p></div>
    <div class="matomo-url">
        <div class="two columns alpha">
            <?php echo $view->formLabel('matomo-url', __('Matomo URL')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Enter the absolute HTTP or HTTPS Matomo server URL, without credentials, a query string, or a fragment.'); ?>
            </p>
            <?php echo $view->formText('matomo-url', $matomoURL); ?>
        </div>
    </div>
    <div class="matomo-site-id">
        <div class="two columns alpha">
            <?php echo $view->formLabel('matomo-site-id', __('Matomo Site Id')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Enter the positive whole-number Matomo site ID for this Omeka instance.'); ?>
            </p>
            <?php echo $view->formText('matomo-site-id', $matomoSiteId); ?>
        </div>
    </div>
</div>

<div class="field">
    <div><h2>Additional Options</h2></div>
    <div><p>These options are optional and can be left blank or used in part.</p></div>
    <div class="tracking-all-subdomains">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-all-subdomains', __('Track Visitors Across Subdomains')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Track visitors across all subdomains of %s </br>', $siteTitle); ?>
                <?php echo __('So if one visitor visits x.%s and y.%s, they will be counted as a unique visitor.', $domain, $domain); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-all-subdomains', true, null, $trackingAllSubdomains ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-group-by-domain">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-group-by-domain', __('Prepend Site Domain to Page Title')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Prepend the site domain to the page title when tracking</br>'); ?>
                <?php echo __('So if someone visits the \'About\' page on blog.%s it will be recorded as \'blog / About\'. This is the easiest way to get an overview of your traffic by sub-domain.' , $domain); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-group-by-domain', true , null, $trackingGroupByDomain ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-all-aliases">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-all-aliases', __('Hide Alias URL Clicks in Outlinks Report')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('In the "Outlinks" report, hide clicks to known alias URLs of this site</br>'); ?>
                <?php echo __('So clicks on links to Alias URLs (eg. x.%s) will not be counted as "Outlink".' , $domain); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-all-aliases', true , null, $trackingAllAliases ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-noscript">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-noscript', __('Track Users Without JavaScript')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Record basic pageviews using a tracking image when JavaScript is disabled. Respects DoNotTrack when enabled. Query strings are omitted from image tracking when campaign tracking is disabled.'); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-noscript', true , null, $trackingNoscript ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-custom-dimension-id">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-custom-dimension-id', __('Custom Dimension ID')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Create a visit-scoped Custom Dimension in Matomo and enter its positive whole-number ID. Leave both dimension fields blank to disable.'); ?>
            </p>
            <?php echo $view->formText('tracking-custom-dimension-id', get_option('trackingCustomDimensionId')); ?>
        </div>
    </div>
    <div class="tracking-custom-dimension-value">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-custom-dimension-value', __('Custom Dimension Value')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('A fixed value sent for every visitor, for example a collection name.'); ?>
            </p>
            <?php echo $view->formText('tracking-custom-dimension-value', get_option('trackingCustomDimensionValue')); ?>
        </div>
    </div>
    <div class="tracking-do-not-track">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-do-not-track', __('Respect DoNotTrack')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Skip tracking when visitors enable DoNotTrack in their browser. Applies to JavaScript and image tracking.'); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-do-not-track', true , null, $trackingDoNotTrack ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-disable-cookies">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-disable-cookies', __('Disable tracking cookies')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Disable all tracking cookies.</br>'); ?>
                <?php echo __('Disables all first party cookies. Existing Matomo cookies for this website will be deleted on the next pageview.</br>'); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-disable-cookies', true , null, $trackingDisableCookies ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-require-consent-for-campaign-tracking">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-require-consent-for-campaign-tracking', __('Disable Campaign Parameters Tracking')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Disable Campaign Parameters Tracking.</br>'); ?>
                <?php echo __('When this option is checked, Matomo will not track campaign parameters and they will be removed from the tracked URLs.</br>'); ?>
            </p>
            <?php echo $view->formCheckbox('tracking-require-consent-for-campaign-tracking', true , null, $trackingRequireConsentForCampaignTracking ? [true] : [false]); ?>
        </div>
    </div>
    <div class="tracking-campaign-name-key">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-campaign-name-key', __('Campaign Name Parameter')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Optional query parameter name, for example campaign. Leave blank for Matomo defaults. Match this setting in your Matomo server configuration.'); ?>
            </p>
            <?php echo $view->formText('tracking-campaign-name-key', get_option('trackingCampaignNameKey')); ?>
        </div>
    </div>
    <div class="tracking-campaign-keyword-key">
        <div class="two columns alpha">
            <?php echo $view->formLabel('tracking-campaign-keyword-key', __('Campaign Keyword Parameter')); ?>
        </div>
        <div class="inputs five columns omega">
            <p class="explanation">
                <?php echo __('Optional query parameter name, for example keyword. Leave blank for Matomo defaults. Disabling campaign tracking also suppresses these custom parameters.'); ?>
            </p>
            <?php echo $view->formText('tracking-campaign-keyword-key', get_option('trackingCampaignKeywordKey')); ?>
        </div>
    </div>
</div>
