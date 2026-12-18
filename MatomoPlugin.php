<?php
/**
 * A simple integration of the matomo service
 * 
 * @package Matomo
 * @copyright Copyright 2024, Christos Sidiropoulos
 * @license http://www.gnu.org/licenses/gpl-3.0.txt GPLv3 or any later version
 */
class MatomoPlugin extends Omeka_Plugin_AbstractPlugin
{
    protected $_hooks = [
        'config',
        'config_form',
        'public_head',
    ];

    /**
     * Display the configuration form.
     */
    public function hookConfigForm(): void
    {
        include 'views/admin/config-form.php';
    }

    /**
     * Process the configuration form submission.
     */
    public function hookConfig($args): void
    {
        // Validate both required fields before changing any saved options.
        $required = $this->validateConfiguration(
            $args['post']['matomo-url'] ?? null,
            $args['post']['matomo-site-id'] ?? null
        );
        set_option('matomoURL', $required['matomoURL']);
        set_option('matomoSiteId', $required['matomoSiteId']);
        // Optional parameter:
        set_option('trackingAllSubdomains', trim($args['post']['tracking-all-subdomains']));
        set_option('trackingGroupByDomain', trim($args['post']['tracking-group-by-domain']));
        set_option('trackingAllAliases', trim($args['post']['tracking-all-aliases']));
        set_option('trackingNoscript', trim($args['post']['tracking-noscript']));
        set_option('trackingVisitorCvCheck', [
            "NAME" => trim($args['post']['tracking-visitor-cv-check-NAME']),
            "VALUE" => trim($args['post']['tracking-visitor-cv-check-VALUE'])
        ]); // TODO up to five!
        set_option('trackingDoNotTrack', trim($args['post']['tracking-do-not-track']));
        set_option('trackingDisableCookies', trim($args['post']['tracking-disable-cookies']));
        set_option('trackingRequireConsentForCampaignTracking', trim($args['post']['tracking-require-consent-for-campaign-tracking']));
        set_option('trackingCustomCampaignQueryParamsCheck', trim($args['post']['tracking-custom-campaign-query-params-check']));
    }

    /**
     * Add safely encoded Matomo configuration to the public page head.
     * 
     * @param mixed $args
     * @return void
     */
    public function hookPublicHead($args): void
    {
        try {
            $config = $this->validateConfiguration(
                get_option('matomoURL'),
                get_option('matomoSiteId')
            );
        } catch (Omeka_Validate_Exception $e) {
            // Older saved settings may not have passed validation.
            return;
        }

        foreach ([
            'trackingAllSubdomains',
            'trackingGroupByDomain',
            'trackingAllAliases',
            'trackingNoscript',
            'trackingDoNotTrack',
            'trackingDisableCookies',
            'trackingRequireConsentForCampaignTracking',
        ] as $option) {
            $config[$option] = (bool) get_option($option);
        }

        // Preserve the legacy values of the unfinished optional features.
        $config['trackingVisitorCvCheck'] = implode(';', (array) get_option('trackingVisitorCvCheck'));
        $config['trackingCustomCampaignQueryParamsCheck'] = (string) get_option('trackingCustomCampaignQueryParamsCheck');

        $json = json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($json === false) {
            // Do not output a partial configuration if an option has invalid UTF-8.
            return;
        }
        queue_js_string('window.matomoConfig = ' . $json . ';');

        // Main js-file:
        queue_js_file('matomo');
    }

    /**
     * Validate and normalize settings for both new submissions and existing options.
     *
     * @throws Omeka_Validate_Exception
     */
    private function validateConfiguration($url, $siteId): array
    {
        $url = is_string($url) ? trim($url) : '';
        $parts = parse_url($url);
        if (!filter_var($url, FILTER_VALIDATE_URL)
            || !is_array($parts)
            || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || empty($parts['host'])
            || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['query']) || isset($parts['fragment'])
        ) {
            throw new Omeka_Validate_Exception(__(
                'Matomo URL must be an absolute HTTP or HTTPS server URL without credentials, a query string, or a fragment.'
            ));
        }

        $siteId = is_string($siteId) || is_int($siteId) ? trim((string) $siteId) : '';
        $id = filter_var($siteId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!ctype_digit($siteId) || $id === false) {
            throw new Omeka_Validate_Exception(__('Matomo Site ID must be a positive whole number.'));
        }

        return ['matomoURL' => rtrim($url, '/') . '/', 'matomoSiteId' => $id];
    }
}
