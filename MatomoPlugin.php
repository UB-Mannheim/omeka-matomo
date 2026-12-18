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
        'public_body',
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
        // Validate all text fields before changing any saved options.
        $required = $this->validateConfiguration(
            $args['post']['matomo-url'] ?? null,
            $args['post']['matomo-site-id'] ?? null
        );
        $tracking = $this->getTrackingOptions($args['post']);
        foreach (array_merge($required, $tracking) as $option => $value) {
            set_option($option, $value ?? '');
        }
        // Optional parameter:
        set_option('trackingAllSubdomains', trim($args['post']['tracking-all-subdomains'] ?? ''));
        set_option('trackingGroupByDomain', trim($args['post']['tracking-group-by-domain'] ?? ''));
        set_option('trackingAllAliases', trim($args['post']['tracking-all-aliases'] ?? ''));
        set_option('trackingNoscript', trim($args['post']['tracking-noscript'] ?? ''));
        set_option('trackingDoNotTrack', trim($args['post']['tracking-do-not-track'] ?? ''));
        set_option('trackingDisableCookies', trim($args['post']['tracking-disable-cookies'] ?? ''));
        set_option('trackingRequireConsentForCampaignTracking', trim($args['post']['tracking-require-consent-for-campaign-tracking'] ?? ''));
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
            $config = array_merge($config, $this->getTrackingOptions());
        } catch (Omeka_Validate_Exception $e) {
            // Older saved settings may not have passed validation.
            return;
        }

        foreach ([
            'trackingAllSubdomains',
            'trackingGroupByDomain',
            'trackingAllAliases',
            'trackingDoNotTrack',
            'trackingDisableCookies',
            'trackingRequireConsentForCampaignTracking',
        ] as $option) {
            $config[$option] = (bool) get_option($option);
        }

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
     * Render the image beacon in HTML so it works without JavaScript.
     */
    public function hookPublicBody($args): void
    {
        if (!get_option('trackingNoscript') || (get_option('trackingDoNotTrack') && in_array($_SERVER['HTTP_DNT'] ?? '', ['1', 'yes'], true))) {
            return;
        }
        try {
            $config = array_merge($this->validateConfiguration(get_option('matomoURL'), get_option('matomoSiteId')), $this->getTrackingOptions());
        } catch (Omeka_Validate_Exception $e) {
            return;
        }

        $serverUrl = new Zend_View_Helper_ServerUrl;
        $params = ['idsite' => $config['matomoSiteId'], 'rec' => 1, 'url' => $serverUrl->serverUrl(true)];
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $params['urlref'] = $_SERVER['HTTP_REFERER'];
        }
        if (get_option('trackingRequireConsentForCampaignTracking')) {
            // Conservatively omit query strings without duplicating Matomo's campaign parser.
            foreach (['url', 'urlref'] as $key) {
                if (isset($params[$key])) {
                    $params[$key] = preg_replace('/[?#].*$/s', '', $params[$key]);
                }
            }
        }
        if ($config['trackingCustomDimensionId'] !== null) {
            $params['dimension' . $config['trackingCustomDimensionId']] = $config['trackingCustomDimensionValue'];
        }
        $src = $config['matomoURL'] . 'matomo.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        echo '<noscript><img referrerpolicy="no-referrer" src="' . html_escape($src) . '" width="1" height="1" style="border:0" alt="" /></noscript>';
    }

    /**
     * Read and validate optional text fields from a submission or saved options.
     */
    private function getTrackingOptions(?array $post = null): array
    {
        $options = [];
        foreach ([
            'trackingCampaignNameKey' => 'tracking-campaign-name-key',
            'trackingCampaignKeywordKey' => 'tracking-campaign-keyword-key',
            'trackingCustomDimensionId' => 'tracking-custom-dimension-id',
            'trackingCustomDimensionValue' => 'tracking-custom-dimension-value',
        ] as $option => $field) {
            $value = $post === null ? (get_option($option) ?? '') : ($post[$field] ?? '');
            if ((!is_string($value) && !is_int($value)) || !preg_match('//u', (string) $value)) {
                throw new Omeka_Validate_Exception(__('Custom tracking fields must contain valid text.'));
            }
            $options[$option] = trim((string) $value);
        }

        $id = $options['trackingCustomDimensionId'];
        if ($id !== '' && (!ctype_digit($id)
            || filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false)) {
            throw new Omeka_Validate_Exception(__('Custom Dimension ID must be a positive whole number.'));
        }
        if (($id === '') !== ($options['trackingCustomDimensionValue'] === '')) {
            throw new Omeka_Validate_Exception(__('Enter both a Custom Dimension ID and value, or leave both blank.'));
        }
        $options['trackingCustomDimensionId'] = $id === '' ? null : (int) $id;
        return $options;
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
