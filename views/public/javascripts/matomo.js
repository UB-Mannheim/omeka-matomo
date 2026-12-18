jQuery(document).ready(function () {
    var config = window.matomoConfig;
    if (!config) {
        return;
    }
    var domain = document.domain; // TODO: temp solution
    var url = new URL(window.location.href); // TODO: temp solution
    var domainAndPath = `${url.hostname}/${url.pathname.split('/').filter(Boolean)[0] || ''}`;

    // <!-- Matomo -->
    var _paq = window._paq = window._paq || [];
    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
    if(config.trackingAllSubdomains) { _paq.push(["setCookieDomain", "*." + domain]); };                       // tracking-all-subdomains
    if(config.trackingGroupByDomain) { _paq.push(["setDocumentTitle", domain + "/" + document.title]); };      // tracking-group-by-domain
    if(config.trackingAllAliases) { _paq.push(["setDomains", ["*." + domainAndPath]]);};                       // tracking-all-aliases
    if(config.trackingDoNotTrack) { _paq.push(["setDoNotTrack", true]); };                                     // tracking-do-not-track
    if(config.trackingDisableCookies) { _paq.push(["disableCookies"]); };                                      // tracking-do-not-track
    if(config.trackingRequireConsentForCampaignTracking) { _paq.push(["disableCampaignParameters"]); };        // tracking-require-consent-for-campaign-tracking
    // Matomo also needs custom names to strip these parameters when campaign tracking is disabled.
    if (config.trackingCampaignNameKey) { _paq.push(['setCampaignNameKey', config.trackingCampaignNameKey]); }
    if (config.trackingCampaignKeywordKey) { _paq.push(['setCampaignKeywordKey', config.trackingCampaignKeywordKey]); }
    if (config.trackingCustomDimensionId) {
        _paq.push(['setCustomDimension', config.trackingCustomDimensionId, config.trackingCustomDimensionValue]);
    }
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function() {
        var u=config.matomoURL;
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', config.matomoSiteId]);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
    })();
    // <!-- End Matomo Code -->
});
