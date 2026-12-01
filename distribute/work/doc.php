<?php

// We don't want to allow direct access to this
defined('ABSPATH') || die('No direct script access allowed');

// check user capabilities
if (! current_user_can('manage_options')) {
    return;
}
?>
<h2><?php esc_html_e('Security Header Generator Documentation', 'security-header-generator'); ?></h2>
<p><?php esc_html_e('This plugin generates the proper security HTTP response headers and generates a Content Security Policy if configured to do so', 'security-header-generator'); ?>.</p>
<h3 id="install"><?php esc_html_e('Install', 'security-header-generator'); ?></h3>
<ul class="the_list">
    <li><?php esc_html_e('Download the plugin, unzip it, and upload to your sites', 'security-header-generator'); ?> <code>/wp-content/plugins/</code> <?php esc_html_e('directory', 'security-header-generator'); ?>
        <ul class="the_list">
            <li><?php esc_html_e('You can also upload it directly to your Plugins admin', 'security-header-generator'); ?></li>
        </ul>
    </li>
    <li><?php esc_html_e('Activate the plugin through the "Plugins" menu in WordPress', 'security-header-generator'); ?></li>
</ul>

<h3 id="usage"><?php esc_html_e('Usage', 'security-header-generator'); ?></h3>
<p><?php esc_html_e('Head over to the admin section of your site and click "Security Headers", configure how you need it to be configured. The configured headers will automatically be implemented.', 'security-header-generator'); ?></p>

<h3 id="gotcha"><?php esc_html_e('IMPORTANT: Hosting Environment Considerations', 'security-header-generator'); ?></h3>
<p><?php echo wp_kses_post(__('If your hosting environment is already setting these headers, most likely your settings in this plugin will <strong>NOT</strong> override the values you specify', 'security-header-generator')); ?>.</p>
<p><?php esc_html_e('If this is the case, please check with your hosting company or review your server configuration for headers being set. The plugin will do its best to override them, but in some environments this is just not possible', 'security-header-generator'); ?>.</p>

<h3 id="settings"><?php esc_html_e('Settings Overview', 'security-header-generator'); ?></h3>

<ul class="the_list">
    <li>
        <h3><?php esc_html_e('Standard Headers Tab', 'security-header-generator'); ?></h3>
        <p><?php esc_html_e('This tab controls the basic security headers that protect your website from common attacks and vulnerabilities.', 'security-header-generator'); ?></p>
        <ul class="the_list">
            <li>
                <strong><?php esc_html_e('Apply to Admin', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php esc_html_e('Choose whether to apply these security headers to the WordPress admin area in addition to your public-facing website. Enabling this provides protection for your admin panel as well.', 'security-header-generator'); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Apply to the REST API', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php echo wp_kses_post(__('Apply the configured headers to WordPress REST API responses. Enabling this also replaces the default WordPress REST CORS handler, so review your CORS settings if clients call the API from another origin.', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Strict Transport Security', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('This forces browsers to only access your site over HTTPS (secure connections), preventing downgrade attacks where someone might try to force an insecure HTTP connection.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Strict-Transport-Security">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Strict-Transport-Security</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Configuration options:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong><?php esc_html_e('Cache Age:', 'security-header-generator'); ?></strong> <?php esc_html_e('How long browsers should remember to use HTTPS, in seconds. The default is 31536000 (one year). To clear a cached HSTS policy for this host, keep HSTS enabled and save 0, then visit the site over HTTPS.', 'security-header-generator'); ?></li>
                            <li><strong><?php esc_html_e('Include Subdomains:', 'security-header-generator'); ?></strong> <?php esc_html_e('Apply this rule to all subdomains (like blog.yoursite.com, shop.yoursite.com). Only enable if ALL your subdomains use HTTPS.', 'security-header-generator'); ?></li>
                            <li><strong><?php esc_html_e('Preload:', 'security-header-generator'); ?></strong> <?php esc_html_e('Submit your site to browsers\' preload lists for maximum security. If enabled, change Cache Age to 63072000 (2 years). Learn more:', 'security-header-generator'); ?> <a href="https://hstspreload.org/" target="_blank">https://hstspreload.org/</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Frame Sources', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls whether other websites can display your site in an iframe or frame. This prevents "clickjacking" attacks where attackers trick users by embedding your site invisibly.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Frame-Options">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Frame-Options</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Options:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>DENY:</strong> <?php esc_html_e('Block all websites from framing your site (most secure)', 'security-header-generator'); ?></li>
                            <li><strong>SAMEORIGIN:</strong> <?php esc_html_e('Only allow your own domain to frame your site (useful if you need iframes on your own site)', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Methods', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls which HTTP request methods (like GET, POST, etc.) external websites can use when accessing your site. This is useful for API security.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Methods">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Methods</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php echo wp_kses_post(__('Select which methods to allow. Most public websites need at least GET (for viewing pages). Clicking "Allow All" will check or uncheck all options. <strong>Note:</strong> Unselected methods will be blocked.', 'security-header-generator')); ?>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Credentials', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Allows browsers to send cookies and authentication information when JavaScript makes requests to your site. Useful for AJAX-based features and API calls that require user authentication.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Credentials">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Credentials</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Default is Yes. Most modern websites need this enabled for JavaScript-driven features to work properly.', 'security-header-generator'); ?>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Allow Headers', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Specifies which HTTP request headers are permitted when making the actual cross-origin request following a preflight. This is the server\'s response to the browser\'s Access-Control-Request-Headers preflight header.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Headers">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Headers</a>
                            </li>
                        </ul>
                    </li>
                    <li><?php echo wp_kses_post(__('Enter a comma-delimited list of header names. Example: <code>Content-Type, Authorization, X-Requested-With</code>', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Expose Headers', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls which response headers are exposed to JavaScript running in the browser. By default, only CORS-safelisted headers are accessible. Use this to expose custom headers your application relies on.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Expose-Headers">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Expose-Headers</a>
                            </li>
                        </ul>
                    </li>
                    <li><?php echo wp_kses_post(__('Enter a comma-delimited list of header names to expose. Example: <code>X-Custom-Header, X-Request-Id</code>', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Max Age', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls how long the results of a preflight request can be cached, reducing the number of OPTIONS roundtrips for repeat cross-origin requests.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Max-Age">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Max-Age</a>
                            </li>
                        </ul>
                    </li>
                    <li><?php esc_html_e('Enter the number of seconds to cache preflight results. Default is 600 (10 minutes). Chrome caps at 7200; Firefox caps at 86400.', 'security-header-generator'); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Access Control Origin', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Specifies which external websites can access your site\'s resources. This helps prevent unauthorized cross-site requests.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Origin">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Access-Control-Allow-Origin</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php echo wp_kses_post(__('Enter a specific domain (like <code>https://example.com</code>) or use <code>*</code> to allow all domains. If left empty, defaults to <code>*</code>.', 'security-header-generator')); ?>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Prevent MimeType Sniffing', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Stops browsers from trying to "guess" the type of files you serve. This prevents attackers from disguising malicious files as safe ones.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Content-Type-Options">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Content-Type-Options</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Origin Referrers', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls how much information about your site is shared when users click links to external websites. This protects user privacy.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Referrer-Policy">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Referrer-Policy</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Policy options (from most private to least private):', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>no-referrer:</strong> <?php esc_html_e('Share no information at all', 'security-header-generator'); ?></li>
                            <li><strong>strict-origin:</strong> <?php esc_html_e('Only share your domain name, only on secure (HTTPS) connections (recommended)', 'security-header-generator'); ?></li>
                            <li><strong>origin:</strong> <?php esc_html_e('Only share your domain name', 'security-header-generator'); ?></li>
                            <li><strong>same-origin:</strong> <?php esc_html_e('Share full URL within your own site, but only domain for external sites', 'security-header-generator'); ?></li>
                            <li><strong>strict-origin-when-cross-origin:</strong> <?php esc_html_e('Share full URL on your site, domain only for external sites (on secure connections)', 'security-header-generator'); ?></li>
                            <li><strong>origin-when-cross-origin:</strong> <?php esc_html_e('Share full URL on your site, domain only for external sites', 'security-header-generator'); ?></li>
                            <li><strong>no-referrer-when-downgrade:</strong> <?php esc_html_e('Share full URL except when moving from HTTPS to HTTP', 'security-header-generator'); ?></li>
                            <li><strong>unsafe-url:</strong> <?php esc_html_e('Always share full URL (least private)', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Force Downloads', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Sends the legacy X-Download-Options header, which controls how Internet Explorer handles file downloads.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><?php esc_html_e('Learn more:', 'security-header-generator'); ?> <a target="_blank" href="https://www.nwebsec.com/HttpHeaders/SecurityHeaders/XDownloadOptions">https://www.nwebsec.com/HttpHeaders/SecurityHeaders/XDownloadOptions</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Cross Domain Origins', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Sends the legacy X-Permitted-Cross-Domain-Policies header to clients that honor Adobe-style cross-domain policies.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Permitted-Cross-Domain-Policies">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/X-Permitted-Cross-Domain-Policies</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Upgrade Insecure Requests', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Instructs browsers to request eligible HTTP resources over HTTPS. The resource must be available over HTTPS.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Upgrade-Insecure-Requests">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Upgrade-Insecure-Requests</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Cross Origin Embedder Policy', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls how your site can embed resources from other domains. This prevents certain types of attacks involving embedded content.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Cross-Origin-Embedder-Policy">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Cross-Origin-Embedder-Policy</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Options:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>unsafe-none:</strong> <?php esc_html_e('Allow embedding external resources without explicit permission (default, less secure)', 'security-header-generator'); ?></li>
                            <li><strong>require-corp:</strong> <?php esc_html_e('Only allow resources explicitly marked as embeddable (more secure, may require configuration)', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Cross Origin Resource Policy', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls which websites can load resources (images, scripts, etc.) from your site. This prevents unauthorized use of your content.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Cross-Origin_Resource_Policy">https://developer.mozilla.org/en-US/docs/Web/HTTP/Cross-Origin_Resource_Policy</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Options:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>same-origin:</strong> <?php esc_html_e('Only your exact domain can use your resources (most secure)', 'security-header-generator'); ?></li>
                            <li><strong>same-site:</strong> <?php esc_html_e('Your domain and subdomains can use your resources', 'security-header-generator'); ?></li>
                            <li><strong>cross-origin:</strong> <?php esc_html_e('Any website can use your resources (least secure)', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Cross Origin Opener Policy', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Controls whether other websites can access your site when opened in popups or new tabs. This prevents certain cross-site attacks.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li>
                                <?php esc_html_e('Learn more:', 'security-header-generator'); ?>
                                <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Cross-Origin-Opener-Policy">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Cross-Origin-Opener-Policy</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php esc_html_e('Options:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>unsafe-none:</strong> <?php esc_html_e('Allow normal popup/tab behavior (default)', 'security-header-generator'); ?></li>
                            <li><strong>same-origin-allow-popups:</strong> <?php esc_html_e('Allow popups but isolate from other origins', 'security-header-generator'); ?></li>
                            <li><strong>same-origin:</strong> <?php esc_html_e('Complete isolation from other origins (most secure)', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </li>

    <li>
        <h3><?php esc_html_e('CSP Headers Tab', 'security-header-generator'); ?></h3>
        <p><?php esc_html_e('Content Security Policy (CSP) is an advanced security feature that controls which external resources your website can load. This prevents many types of attacks including Cross-Site Scripting (XSS).', 'security-header-generator'); ?></p>
        <ul class="the_list">
            <li>
                <strong><?php esc_html_e('Generate CSP', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Enable this to create a Content Security Policy for your site. This will show many additional fields where you can specify which external resources (scripts, styles, images, etc.) are allowed to load.', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><?php echo wp_kses_post(__('Enter external domains in the Source fields using a space-separated list (example: <code>cdn.example.com fonts.google.com</code>)', 'security-header-generator')); ?></li>
                            <li><?php esc_html_e('Learn more:', 'security-header-generator'); ?> <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP" target="_blank">https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Apply to Admin', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php echo wp_kses_post(__('Choose whether to apply the Content Security Policy to your WordPress admin area as well as the public site. <strong>Warning:</strong> This may break admin features if not configured correctly. Test thoroughly.', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Report Only', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php echo wp_kses_post(__('Sends your policy as <code>Content-Security-Policy-Report-Only</code> instead of enforcing it. Browsers report what would have been blocked without actually blocking anything, which makes it the safest way to build and test your policy.', 'security-header-generator')); ?></li>
                    <li><?php esc_html_e('Upgrade Insecure Requests is ignored by browsers in report-only mode, so if it is enabled it is still sent in an enforced Content-Security-Policy header on its own.', 'security-header-generator'); ?></li>
                    <li><?php esc_html_e('Pair this with Report To and a Reporting Endpoint URL so the violations are actually collected somewhere.', 'security-header-generator'); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Report To & Reporting Endpoint URL', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php echo wp_kses_post(__('<strong>Report To:</strong> The name of the reporting group the browser should send violation reports to (example: <code>csp-endpoint</code>).', 'security-header-generator')); ?></li>
                    <li><?php echo wp_kses_post(__('<strong>Reporting Endpoint URL:</strong> The URL that receives the reports. When both are set, a <code>Reporting-Endpoints</code> header is sent that maps the Report To name to this URL.', 'security-header-generator')); ?></li>
                    <li><?php echo wp_kses_post(__('The URL is also added to the policy as a <code>report-uri</code> directive, for browsers that do not support <code>report-to</code> yet.', 'security-header-generator')); ?></li>
                    <li><?php esc_html_e('Learn more:', 'security-header-generator'); ?> <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Reporting-Endpoints" target="_blank">https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Reporting-Endpoints</a></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Inline Script and Style Nonces', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php echo wp_kses_post(__('Enable Nonce for <code>script-src</code>, <code>script-src-elem</code>, <code>style-src</code>, or <code>style-src-elem</code>. When set, an element directive takes precedence over its base directive. Nonces apply to elements only, so inline event handlers and style attributes use their own rules.', 'security-header-generator')); ?></li>
                    <li><?php esc_html_e('The plugin adds the nonce to scripts printed through the WordPress inline script API. Set the matching nonce yourself on trusted script or style tags printed directly by your theme or plugin. WordPress has no automatic nonce hook for inline styles.', 'security-header-generator'); ?></li>
                    <li>
                        <?php esc_html_e('Use the current response’s nonce in your theme or plugin:', 'security-header-generator'); ?>
                        <code><?php echo esc_html('<style nonce="<?php echo esc_attr(KCP_CSPGEN_Headers::get_csp_nonce()); ?>">'); ?></code>
                    </li>
                    <li><?php echo wp_kses_post(__('When Nonce and Inline are both enabled on a directive, browsers that support nonces ignore <code>unsafe-inline</code>. Bypass full-page caching for nonce-bearing responses so the header and markup use a fresh matching nonce.', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Trusted Types', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php esc_html_e('Enable Require Trusted Types to require trusted values at supported JavaScript injection sinks. Start in Report Only mode and check your theme and plugins for violations before enforcing.', 'security-header-generator'); ?></li>
                    <li><?php echo wp_kses_post(__('Trusted Types Policy Names restricts which policies scripts can create. Enter space-separated policy names, leave it blank to omit the restriction, or enter <code>\'none\'</code> by itself to block policy creation.', 'security-header-generator')); ?></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('CSP Presets', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php esc_html_e('Quick start templates are available to help you configure CSP for common scenarios:', 'security-header-generator'); ?></li>
                    <li>
                        <strong><?php esc_html_e('WordPress Core Only (Strict):', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('Minimal external sources - only WordPress.org, Gravatar, and Google Fonts. Good starting point for basic sites.', 'security-header-generator'); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e('WooCommerce Compatible:', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('WordPress Core plus payment gateways (PayPal, Stripe), common WooCommerce extensions, and analytics.', 'security-header-generator'); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Page Builder Friendly:', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('WordPress Core plus Google Fonts, video embeds, CDN sources. Allows inline styles/scripts required for Elementor/Divi.', 'security-header-generator'); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Locked Down (Maximum Security):', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('Self only for most directives. No inline/eval. Minimal external sources. Best for static/admin-only sites.', 'security-header-generator'); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Development/Testing:', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('Permissive settings. Allows localhost and common development tools. Good for staging environments.', 'security-header-generator'); ?>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Important:', 'security-header-generator'); ?></strong>
                        <?php esc_html_e('Selecting a preset replaces the directive source fields and checkboxes in the form. Export your current settings first if you want to keep a copy.', 'security-header-generator'); ?>
                    </li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Understanding CSP Directive Configuration', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php esc_html_e('Source-list directives such as script-src and style-src have a source field and extra settings checkboxes.', 'security-header-generator'); ?></li>
                    <li>
                        <strong>1. <?php esc_html_e('Source Field (Left Side):', 'security-header-generator'); ?></strong>
                        <ul class="the_list">
                            <li><?php esc_html_e('Enter external domains that should be allowed for this type of resource', 'security-header-generator'); ?></li>
                            <li><?php echo wp_kses_post(__('Example for scripts: <code>cdn.jsdelivr.net ajax.googleapis.com</code>', 'security-header-generator')); ?></li>
                            <li><?php esc_html_e('Separate multiple domains with spaces', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                    <li>
                        <strong>2. <?php esc_html_e('Extra Settings Checkboxes (Right Side):', 'security-header-generator'); ?></strong>
                        <ul class="the_list">
                            <li><strong>Self:</strong> <?php esc_html_e('Include the same origin as the page, including its scheme, host, and port.', 'security-header-generator'); ?></li>
                            <li><strong>Inline:</strong> <?php echo wp_kses_post(__('Allow inline styles/scripts embedded in your HTML. <strong>Warning:</strong> This reduces security and should only be used if necessary.', 'security-header-generator')); ?></li>
                            <li><strong>Eval:</strong> <?php echo wp_kses_post(__('Allow JavaScript string evaluation and WebAssembly compilation. Available on <code>script-src</code> and its <code>default-src</code> fallback.', 'security-header-generator')); ?></li>
                            <li><strong>Unsafe Hashes:</strong> <?php echo wp_kses_post(__('Allow hashes in the source list to also match inline event handlers and <code>style</code> attributes. Script and style directives only.', 'security-header-generator')); ?></li>
                            <li><strong>Report Sample:</strong> <?php esc_html_e('Include the first part of the offending code in violation reports, which makes blocked inline scripts/styles much easier to track down. Script and style directives only.', 'security-header-generator'); ?></li>
                            <li><strong>Strict Dynamic:</strong> <?php echo wp_kses_post(__('Trust scripts loaded by an already-trusted script. When used, browsers ignore domain allow-lists and <code>\'self\'</code> for this directive, so only use it with hashes or nonces. Script directives only.', 'security-header-generator')); ?></li>
                            <li><strong>WASM Unsafe Eval:</strong> <?php esc_html_e('Allow WebAssembly compilation. Choose either Eval or WASM Unsafe Eval on script-src or default-src.', 'security-header-generator'); ?></li>
                            <li><strong>None:</strong> <?php esc_html_e('Block all sources for this directive. This overrides the source field and every other checkbox for the directive.', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </li>

    <li>
        <h3><?php esc_html_e('Permissions Headers Tab', 'security-header-generator'); ?></h3>
        <p><?php esc_html_e('Permissions Policy (formerly Feature Policy) controls which browser features and APIs your website and embedded content can use. This prevents malicious scripts from accessing sensitive features like camera, microphone, or geolocation.', 'security-header-generator'); ?></p>
        <ul class="the_list">
            <li>
                <strong><?php esc_html_e('Configure Permissions Policy', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li>
                        <?php esc_html_e('Enable this to control browser feature permissions. For each feature, you can choose:', 'security-header-generator'); ?>
                        <ul class="the_list">
                            <li><strong>None:</strong> <?php esc_html_e('Block this feature completely', 'security-header-generator'); ?></li>
                            <li><strong>Any:</strong> <?php esc_html_e('Allow from any domain (least secure)', 'security-header-generator'); ?></li>
                            <li><strong>Self:</strong> <?php esc_html_e('Only allow from your own domain (recommended)', 'security-header-generator'); ?></li>
                            <li><strong>Source:</strong> <?php esc_html_e('Allow from specific domains you list', 'security-header-generator'); ?></li>
                        </ul>
                    </li>
                    <li>
                        <?php echo wp_kses_post(__('For Source, enter space-separated origins with their scheme and enclose each one in double quotes. Example <code>"https://example.com" "https://trusted-site.com"</code>.', 'security-header-generator')); ?>
                    </li>
                    <li><?php esc_html_e('Learn more:', 'security-header-generator'); ?> <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy" target="_blank">https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Permissions-Policy</a></li>
                </ul>
            </li>
            <li>
                <strong><?php esc_html_e('Apply to Admin', 'security-header-generator'); ?></strong>
                <ul class="the_list">
                    <li><?php esc_html_e('Choose whether to apply Permissions Policy to your WordPress admin area as well as the public site.', 'security-header-generator'); ?></li>
                </ul>
            </li>
        </ul>
    </li>
</ul>

<div class="technical-section">
    <h3><?php esc_html_e('Technical Reference: CSP Directives', 'security-header-generator'); ?></h3>
    <p><em><?php esc_html_e('These descriptions explain the source, reporting, and sandbox directives available in the CSP settings.', 'security-header-generator'); ?></em></p>
    <ul class="the_list">
        <?php
        // the directives
        $_directives = KCP_CSPGEN_Configs::get_csp_directives();

        // loop them
        foreach ($_directives as $_k => $_v) {
        ?>
            <li>
                <strong><?php echo esc_html($_k); ?></strong><br />
                <?php echo wp_kses_post($_v['desc']); ?>
            </li>
        <?php
        }
        ?>
    </ul>

    <h3><?php esc_html_e('Technical Reference: Permissions Policy Directives', 'security-header-generator'); ?></h3>
    <p><em><?php esc_html_e('This section provides technical details about each Permissions Policy directive. Note that browser support varies by directive.', 'security-header-generator'); ?></em></p>
    <ul class="the_list">
        <?php
        // the directives
        $_directives = KCP_CSPGEN_Configs::get_permissions_directives();

        // loop them
        foreach ($_directives as $_k => $_v) {
        ?>
            <li>
                <strong><?php echo esc_html($_k); ?></strong><br />
                <?php echo wp_kses_post($_v['desc']); ?>
            </li>
        <?php
        }
        ?>
    </ul>
</div>