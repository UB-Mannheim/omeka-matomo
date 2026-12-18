# Matomo Plugin for Omeka Classic

This plugin integrates [Matomo Analytics](https://github.com/matomo-org/matomo) into your [Omeka Classic](https://omeka.org/classic/) installation. It enables site administrators to track and analyze visitor behavior within their Omeka sites seamlessly.

## Features

- Adds Matomo tracking code to all public-facing Omeka pages.
- Tracks user interactions and provides insights through the Matomo dashboard.
- Customizable tracking settings within the configuration panel.

## Requirements

- **Omeka Classic**: Version 2.0 or higher
- **PHP**: Version 7.1 or higher
- **Matomo Analytics**: Compatibility target is version 5.1 or higher, self-hosted or via Matomo Cloud. The campaign-disabling option uses [`disableCampaignParameters()`](https://developer.matomo.org/guides/tracking-javascript), introduced in Matomo 5.1; older Matomo versions are not supported
- **Public theme**: Must include Omeka's `public_head` hook, plus `public_body` for the no-JavaScript image fallback

## Installation

1. Clone or download this repository to your local system.
2. Upload the plugin folder to the `/plugins` directory of your Omeka Classic installation.
3. Install the plugin via the Omeka plugin panel.
4. Configure the plugin by entering your **Matomo instance URL**  and **Site ID**.
   - Your absolute HTTP or HTTPS Matomo instance URL (e.g., `https://analytics.example.com/`), without credentials, a query string, or a fragment.
     Subdirectory installations are supported (e.g., `https://analytics.example.com/matomo/`). The plugin adds a trailing slash automatically when needed.
   - Your positive whole-number Site ID from Matomo (found in the Matomo admin panel under **Settings > Websites**).
   - Optional: Customize tracking options:
      - Track visitors across all subdomains (experimental)
      - Prepend the site domain to the page title when tracking
      - In the "Outlinks" report, hide clicks to known alias URLs of this site (experimental)
      - Track users with JavaScript disabled using an image fallback
      - Set a visitor Custom Dimension using a dimension ID and fixed value
      - Respect browser DoNotTrack settings
      - Disable all tracking cookies
      - Disable Campaign Parameters Tracking
      - Use custom parameter names for campaign name and keyword

The subdomain and alias controls have known domain/path limitations. Explicit cookie-domain and alias settings are deferred to `feature/domain-alias-tracking`.

## Usage

Once configured, the plugin will automatically inject the Matomo tracking code into your Omeka site's public theme. All visitor data will be available in your Matomo dashboard.

To send visitor metadata, create a **visit-scoped Custom Dimension** in Matomo and enter its ID and a fixed value for all visitors. Leave both fields blank to disable. Custom campaign fields accept parameter names, such as `campaign` and `keyword`; leave blank for defaults and match custom names in the [Matomo server configuration](https://matomo.org/faq/how-to/faq_120/).

**Track Users Without JavaScript** records pageviews using a `<noscript>` image in the theme's `public_body` hook and respects DoNotTrack. When campaign tracking is disabled, it omits all query strings from page and referrer URLs. It does not activate when JavaScript is enabled but the tracker is blocked.

## Contributing

Contributions are welcome! Please feel free to submit a pull request or open an issue if you encounter a bug or have a feature request.

## License

This plugin is released under the [GPLv3 License](https://opensource.org/licenses/GPL-3.0). See the LICENSE file for details.
