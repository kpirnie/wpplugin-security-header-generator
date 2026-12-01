=== Security Header Generator ===
Contributors: kevp75
Donate link: https://paypal.me/kevinpirnie
Tags: security, security headers, content security policy, permissions, permissions policy
Requires at least: 6.0.9
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 6.1.04
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html
 
This plugin generates the proper security HTTP response headers to keep your site secured.
 
== Description ==
 
Configure security headers, Content Security Policy (CSP), and browser permissions from the WordPress dashboard.

* Standard headers include HSTS, frame and MIME-sniffing protections, Referrer-Policy, cross-origin embedder, opener, and resource policies, and CORS controls.
* CSP supports presets, report-only mode, violation reporting, and opt-in nonces for inline script and style elements. Applicable directives also offer `unsafe-hashes`, `report-sample`, `strict-dynamic`, and `wasm-unsafe-eval`.
* Permissions-Policy controls access to browser features such as the camera, microphone, and geolocation.
* Choose whether to apply headers to the WordPress admin and REST API. Export and import settings to back up and restore your configuration.
 
== Installation ==
 
1. Download the plugin, unzip it, and upload to your sites `/wp-content/plugins/` directory
    1. You can also upload it directly to your Plugins admin
2. Activate the plugin through the 'Plugins' menu in WordPress
 
== Frequently Asked Questions ==

= Why do I need this plugin? =

It is a simplified way to set security headings for your website which will help mitigate attacks.
 
= What is a Content Security Policy? =
 
A Content Security Policy is an added layer of security that helps to detect and mitigate certain types of attacks, including Cross Site Scripting (XSS) and data injection attacks.
 
= How can I configure my Content Security Policy? =

In the CSP Headers tab, enable Generate the CSP? and add the sources your site needs. You can start with a preset for WordPress Core, WooCommerce, page builders, locked-down sites, or development.

Turn on Report Only? to see what would be blocked before enforcing the policy. To collect violation reports, enter a Report To group name and a Reporting Endpoint URL. The plugin sends the Reporting-Endpoints header and includes report-uri as a fallback. Upgrade Insecure Requests stays enforced when enabled.

Browse the site, review the violations, and update your sources. Scripts, stylesheets, and embeds may load additional resources. Once the policy works for your site, turn off Report Only? to enforce it.

= How do CSP nonces work for inline scripts and styles? =

Nonce is an opt-in option for `script-src`, `script-src-elem`, `style-src`, and `style-src-elem`. An explicit `-elem` directive takes precedence for elements. Inline still adds `'unsafe-inline'`, which browsers that support nonces ignore when the same directive also contains a nonce.

Scripts rendered through the WordPress inline script attribute hook receive the nonce automatically. For hardcoded script tags and trusted inline style tags, your theme or plugin must set the nonce attribute using `esc_attr(KCP_CSPGEN_Headers::get_csp_nonce())`. WordPress does not automatically add nonces to inline style tags. Use the current response's nonce each time and configure full-page caches and CDNs to bypass responses that use it. Nonces apply to script and style elements. Inline event handlers and style attributes use their attribute directives.

= How can I upgrade insecure resource requests to HTTPS? =

In the Standard Headers tab, turn on Upgrade Insecure Requests and save your settings.

= Is there any documentation? =

Sure is, in the plugin settings, look for the Documentation tab.

= Can I backup the settings? =

Sure can.  In the plugin settings, look for the Export/Import Settings tab.

= What if I need support? =

You can reach out at the plugins page in the WordPress.org plugin respository.

= What kind of support will you give me once I have this installed? =

Please understand, I cannot generate the proper headers for you through the wordpress.org support due to the amount of time it could take to do it along with the access I would need.  However, I can be contacted here: https://kevp.us/contact and we can discuss it.

== Screenshots ==
 
1. Standard Header Settings
2. Content Security Policy Settings
3. Permissions Settings
4. Documentation
5. Headers Set
 
== Changelog ==

= Unreleased =
* Update: Tested up to WordPress 7.2
* Add: Opt-in CSP nonces for inline script and style elements

= 6.1.04 =
* Verify: WP Core 7.1.2
* Fix: broken sandbox description
* Fix: read HSTS directives from the sts_group wrapper with flat-key fallback
* Fix: stop wiping core REST response headers before applying ours
* Fix: align Permissions-Policy directives
* Fix: skip Access-Control-Allow-Credentials when the allowed origin is a wildcard
* Remove: obsolete X-Content-Security-Policy header
* Fix: remove plugin options from every subsite on multisite uninstall
* Fix: make preset, backup handler, and backup script strings translatable
* Chore: correct common.php docblock and drop dead $_defaults from the CSP builder
* Add: Reporting-Endpoints header and report-uri fallback for CSP reporting
* Add: CSP report-only mode with upgrade-insecure-requests kept enforced
* Add: unsafe-hashes, report-sample, strict-dynamic, and wasm-unsafe-eval CSP keywords
* Docs: remove documentation for the retired WordPress Defaults toggle

= 6.0.86 =
* Remove: unused basic auth credential fields and purge stored values
* Fix: uninstall to remove the options the plugin actually creates
* Fix: duplicated sandbox directive and array-to-string conversion in the CSP builder
* Fix: Correct the PHP version comparison in the admin notice
* Fix: Version enqueued assets against the plugin version instead of time()
* Fix: Only build the settings page in the admin
* Fix: Render the markup in the documentation strings instead of escaping it
* Fix: Translate the submenu labels and fill in their page titles
* Remove: dead code
* Fix: Drop redundant translation calls, dead Permissions-Policy branch, and trailing STS separator

= 6.0.76 =
* Fix version tested bump back to 7.1
   * 7.2 is in too early stages to use

= 6.0.75 =
* Verify: WP Core 7.2
* Fix: Plugin checker issues
    * migration json export, inline script versioning, false positives

= 6.0.65 =
* Fix: select2 selector
* Add: 'class' attribute to: link, switch, wysiwyg, image, file, gallery, repeater, group, accordion, heading, html, separator, and message fields
* Add: framework identifier
* Enforce: PHP 8.2 Min.

= 6.0.51 =
* Verify: WP Core 7.1

= 6.0.43 =
* Fix: Settings save empty array

= 6.0.23 =
* Implement: Settings migration from v5.x
    * Just in case, the old version is backed up to `wpsh_settings_pre_migration_backup`
    * End user is prompted to download it and back it up locally before removing it.
    * Why? If downgrading to a previous version, the options can get restored
* Restructured: Standard headers
    * better organization and management for me
    * happy coincidence: better performance in both admin and front-end
* Update: reworked settings
    * Replaced exsiting setting framework with mine
* Fixed: Switch and single checkbox value saving
* Fixed: Access-Control-Allow-Credentials value on set
    * was setting as boolean, now is string
* Fixed: Settings backup/export
* Add: New CORS related headers
    * Access-Control-Expose-Headers
    * Access-Control-Allow-Headers
    * Access-Control-Max-Age
    * See here for more information: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/

= 5.4.77 =
* Add: Presets for CSP
* Rework JS to vanilla
* Add: get_our_option cache
* Add: filters to permissions directives and csp directives
    * `wpsh_csp_directives` allows you to modify the returned array of items
    * `wpsh_permissions_directives` allows you to modify the returned array of items

= 5.3.83 = 
* Update: Documentation
* Remove: Minified css and js
    * Not necessary files are small enough
* Corrected: Some more "plugin checker" items
    * Direct db in uninstall
* Remove: WordPress defaults
* Add: Report-To CSP directive
    * See here for more information: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Content-Security-Policy/report-to

= 5.3.77 =
* Update: Fixes for "plugin checker"
* Remove: Permissions-Policy: ambient-light-sensor
    * Not compatible with any browsers: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Permissions-Policy/ambient-light-sensor
* Remove: Permissions-Policy: magnetometer
    * Not compatible with any browsers: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Permissions-Policy/magnetometer
* Remove: Permissions-Policy: sync-xhr
    * Completely removed from spec
* Add: The following list of Permissions-Policy attributes:
    * bluetooth
    * captured-surface-control
    * compute-pressure
    * cross-origin-isolated
    * deferred-fetch
    * deferred-fetch-minimal
    * otp-credentials
    * storage-access
    * window-management

= 5.3.67 =
* Verify: Core 7.0
* Update: PHP 8.2 requirement
* Update: Defaults for WordPress
    * JS controller was causing issues with fields no populating properly
* Remove: Enforce Certificate Transparency
    * Deprecated: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Expect-CT

= 5.3.01 =
* Verify: WP Core 6.9
* Update: PHP 8.1 requirement
* Update: Defaults for WordPress
* Update: 'None' CSP now actually changes to None. 
    * Originating values in sources will be retained in case you need to change back. 
    * This only persists before you save the settings, so if you intend to save and test, please make sure to back them up manually.

= 5.2.99.1 =
* Forgot to update WP Core Version tested...

= 5.2.99 =
* Added: 'base-uri' directive
* Removed: Multisite functionality
    * Was causing issues on some hosts where the headers would not apply properly
* Renamed: 'Allow Unsafe' to 'Extras'
    * to allow for 'none', 'self', 'unsafe-inline', 'unsafe-eval'
* Removed: 'self' in CSP Policies from auto-injection
* Removed: 'report-to' directive
    * this will make a comeback once the "Reporting-Endpoints" has full browser coverage
* Fixed: WP Defaults not populating the 'connect-src' in settings
* Removed: PHP 8.2 restrictions
    * Implemented notice to upgrade though.

= 5.2.03 =
* Requirements: WP Core: 6.0.9
    * Next version will be incompatible with PHP 7.4
* Verify: WP Core 6.8 Compatability
* Verify: PHP 8.4 Compatibility
* Fix: Field Not Found in settings for Report to
* Fix: Removed 'nothing' for unsafe settings
    * literally did nothing anyways, and wasn't actually meant for that
    * the keyword 'none' should be added to "Source" if it is needed
* Fix: "apply_child_override" warnings
* Add: PHP Upgrade Notice for any site under PHP 8.1

= 5.1.31 =
* Fix: Issue where menu would disappear on non-multisite

= 5.1.29 =
* Fix: Some undefined array keys when some settings not set
* Verify: WP Core 6.7 Compatibility
* Fix: Defaults for settings. 
    * Found headers were being applied after turning off setting that should not have been
* Clean Up: Versions older than 4

= 5.0.11 =
* Add: `sandbox` directive for Content Security Policy
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Content-Security-Policy/sandbox
* Fix: Application of CSP headers when there is no value set
    * No longer sets the directive if nothing is configured for it.
* Fix: Some styling in the admin pages
* Remove: Deprecated CLI methods
* Update: JS Libraries for settings framework
* Verified: PHP 8.3 Compatibility

= 4.6.01 =
* Verified: WP Core 6.6 Compatibility
* Updated: settings fw: Fixed: PHP 8.x deprecated notices.
* Updated: Documentation
* Removed: references to implementation to avoid confusion

= 4.1.22 =
* Removed: CLI Generator
* Verified: WP Core 6.5 Compatibility
* Add: Apply CSP to REST API
    * Please be aware, once this is switched on it will also be active for the admin area of the site.
    * Hook: `wpsh_send_restapi_headers`

= 4.0.01 =
* Verified: Core Version 6.4 compliant
* Remove: `navigate-to` directive for Content Security Policy
    * Per: https://docs.w3cub.com/http/headers/content-security-policy/navigate-to no longer supported in any browser
* Add: `report-to` directive for Content Security Policy
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Content-Security-Policy/report-to
    * Please be aware, this directive currently does nothing in Firefox and Safari
* Updated: Wordpress Defaults.  Compliant ONLY with the following:
    * Plugins: Gravity Forms
    * Themes: Twenty Twenty, Twenty Twenty-One, Twenty Twenty-Two, Twenty Twenty-Three
* Updated: Wordpress Core version requirements to 5.6.10

= 3.9.77 =
* Fix: Autofill on Basic Auth fields
* Add: Access-Control-Allow-Methods header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Methods
    * Default: GET, POST, HEAD
        * These are Wordpress default allowable methods for the REST API
    * Hook: `wpsh_acam_header`
* Add: Access-Control-Allow-Credentials
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Credentials
    * Default: true
    * Hook: `wpsh_acac_header`
* Updated: Documentation

= 3.9.12 =
* Update: Documentation
* Fix: Autoloader not including the settings
    * **NOTE** I had to manually include them, but not anymore :)
* Add: Directives to the COEP
    * `require-corp` and `unsafe-none`
    * **NOTE** `require-corp` will require you to configure the Cross-Origin-Resource-Policy header
* Remove older versions

= 3.9.01 =
* Fix: Deprecation notice in CLI
* Fix: Deprecated `get_page_by_title`
* Optimize: Class loading with Composers autoloader and it's optimizations
* Updated: JS libraries (codemirror, leaflet, etc).
* Improved: Some JS and CSS coding.

= 3.8.14 = 
* Fix: PHP 8.1 deprecation notice on `rtrim`
* Add: Cross-Origin-Resource-Policy header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Cross-Origin_Resource_Policy
    * Default: same-origin
    * Hook: `wpsh_corp_header`

= 3.8.01 =
* Fix: CSP Headers being set in admin when not configured to do so
    * change in WP core `send_headers` or `admin_init` actions between Core 6.2 and Core 6.2.2
* Add: More concise boolean checks
* Add: Option for applying Content Security Policy headers to admin separately from primary security headers application setting
* Add: Option for applying Feature Policy headers to admin separately from primary security headers application setting
* Fix: Default CSP Script and Styles headers WP Defaults
* Remove: Implementation page in settings  
    * No longer a need for this
* Update: Documentation for the above

= 3.7.23 =
* Remove: `document-domain` from the Permissions-Policy header
    * no longer supported: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/document-domain
* Remove: `execution-while-not-rendered` from the Permissions-Policy header
    * no longer supported: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/execution-while-not-rendered
* Remove: `execution-while-out-of-viewport` from the Permissions-Policy header
    * no longer supported: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/execution-while-out-of-viewport
* Remove: `navigation-override` from the Permissions-Policy header
    * completely removed
* Remove: `gamepad` from the Permissions-Policy header
    * no longer supported: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/gamepad
* Remove: The FLoC Permission Policy. 
    * completely removed
* Add: `hid` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/hid
* Add: `identity-credentials-get` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/identity-credentials-get
* Add: `idle-detection` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/idle-detection
* Add `publickey-credentials-create` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/publickey-credentials-create
* Add `screen-wake-lock` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/screen-wake-lock
* Add `serial` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/serial
* Add `web-share` to the Permissions-Policy Header
    * https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy/web-share

= 3.6.79 =
* Remove: `prefetch-src` from the Content-Security-Policy
    * no longer supported: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Content-Security-Policy/prefetch-src

= 3.6.46 =
* Fix: Implementation Page
    * now accurately reflects the confguration set

= 3.6.44 =
* Verify: Up to 6.3 Compliant
* Fix: PHP 8.2 deprecation notices in field Framework

= 3.6.33 = 
* Test: Up to 6.2 compliant

= 3.6.22 =
* Add: setting for allowing an access control origin
    * This should help out with CORS issues, especially from google

= 3.6.11 =
* Fix: PHP 8 warning messages
    * `Warning: Undefined array key "Permissions-Policy"`
* Fix: PHP 8 fatal error on special circumstance
    * `KCP_CSPGEN_Headers::kp_get_generated_csp(): Return value must be of type array, string returned`

= 3.6.02 =
* Test: Up to 6.1.2 compliant
* Fixed: Directory traversal in plugin
* Fixed: Added check/uncheck all option for checkbox field.
* Updated: Google Web Fonts array added new fonts.
* Updated: JS libraries (codemirror, leaflet, etc).
* Improved: Some JS and CSS coding.

= 3.5.17 =
* Test: Up to 6.1.1 compliant
* Remove: Server identifiers removers. 
* Rework: Broke out the front-end and admin headers to separate methods
* Fix: Check for duplicate headers, or already set headers

= 3.4.28 =
* Fix: Typo in versioning

= 3.4.27 =
* Test: Up to 6.0.2 compliant
* Tech: force PHP 7.4 minimum
* Remove: Upgrader hook
    * this is no longer needed
* Remove: X-XSS-Protection Header
    * was depracated in version 2.2.13. Only compatible browsers as of 7/14/2022 are Edge and and Safari
      Use CSP to mitigate XSS

= 3.3.01 =
* Test: Up to 6.0 compliant
* Test: Up to PHP 8.1 Compliant
* New: Plugin Icon =)
* Updated: Settings Field Framework
    * Added: Number field "min", "max", "step" options.
    * Updated: Google Web Fonts array added new fonts.
    * Updated: JS libraries (codemirror, leaflet, etc).
    * Improved: Group field "custom title and prefix" option (samples added).
    * Improved: Some JS and CSS coding.

= 3.2.37 =
* Fix: Eval and Inline for empty directives

= 3.2.34 =
* Fix: Forgot a debugging var_dump... SMH

= 3.2.33 =
* Fix: Include blank directives:
    * Even if the directives are blank for the CSP, they should still be included with the 'self' flag
* Test: Up to 5.9.2 compliant
* Fix: CLI performance.  
    * Was timing out, then skipping some directives on larger sites.

= 3.1.02 =
* Fix: Default WP CSP headers not being set
* Fix: Implementation now includes Default WP
* Feature: Implement debug check to queue unminified style and scripts
* Fix: Implementation from the CLI pulls

= 3.0.77 = 
* Update: Settings framework

= 3.0.68 =
* Fix: OR to ||
    * forgot about it in the main plugin file
* Update: translatable resources
    * New: /languages/security-header-generator.pot

= 3.0.10 =
* Fix: Array issue
* Fix: Strict typing issue

= 3.0.09 =
* Feature: Implement post update hook to try to properly migrate existing settings to the new format
* Update: Change exportable/importable settings names, more legible
    * While I will do my best to automate this, please note it may not be perfect... I am only human after all ;)
    * If you export your settings before updating, you can import them again after updating and the below will be 
      taken care of for you.
    * Just in case it does not work 100%, please export your settings before updating to this version and 
      perform a search and replace for the string to remove it:
        * Search: "kp_cspgen_"
        * Replace: null|nothing|empty
    * NOTE: If you do not export your settings I will not guarantee that you will not have to reconfigure the plugin.
      Although... I did take a backup ;) You will need to hop into your database to grab it though, it will be in your
      options table, and it is called: `wpsh_TEMP_settings`.  I will have this automatically removed in a future update
* Add: Option to remove server advertising.
* Add: Expect-CT header
    * The Expect-CT header lets sites opt in to reporting and/or enforcement of Certificate Transparency requirements, 
      to prevent the use of misissued certificates for that site from going unnoticed.
    * Doc: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Expect-CT
    * Hook: `wpsh_expectct_header`
* Updated: Feature Policies.
    * Removed the following: battery, layout-animations, legacy-image-formats, oversized-images, screen-wake-lock, 
      unoptimized-images, unsized-media, web-share
    * The above no longer have any browser support.
    * Added: Descriptive descriptions for each directive
* Updated: Content Security Policy
    * Added: the following fetch directives: 
        * child-src, manifest-src, object-src, prefetch-src, script-src-elem, 
          script-src-attr, style-src-elem, style-src-attr, worker-src, navigate-to
    * Added: Unsafe Inline and Unsafe Eval settings on each CSP directive
    * Added: Descriptive descriptions for each directive
    * Reworked: Settings for the entire section, which of course caused me to rewrite the way they are implemented.
