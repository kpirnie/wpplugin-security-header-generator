# Security Header Generator

[![GitHub Issues](https://img.shields.io/github/issues/kpirnie/wpplugin-security-header-generator?style=for-the-badge&logo=github&color=006400&logoColor=white&labelColor=000)](https://github.com/kpirnie/wpplugin-security-header-generator/issues)
[![Last Commit](https://img.shields.io/github/last-commit/kpirnie/wpplugin-security-header-generator?style=for-the-badge&labelColor=000)](https://github.com/kpirnie/wpplugin-security-header-generator/commits/main)
[![License: MIT](https://img.shields.io/badge/License-MIT-orange.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=000)](LICENSE)
[![PHP](https://img.shields.io/badge/Up%20To-php8.5-777BB4?logo=php&logoColor=white&style=for-the-badge&labelColor=000)](https://php.net)
[![WordPress](https://img.shields.io/badge/Min.%20WP-6.0.9-3858e9?logo=wordpress&logoColor=white&style=for-the-badge&labelColor=000)](https://wordpress.org/)
[![Kevin Pirnie](https://img.shields.io/badge/-KevinPirnie.com-000d2d?style=for-the-badge&labelColor=000&logoColor=white&logo=data:image/svg%2Bxml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLXdpZHRoPSIxLjgiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+CiAgPGNpcmNsZSBjeD0iMTIiIGN5PSIxMiIgcj0iMTAiLz4KICA8ZWxsaXBzZSBjeD0iMTIiIGN5PSIxMiIgcng9IjQuNSIgcnk9IjEwIi8+CiAgPGxpbmUgeDE9IjIiIHkxPSIxMiIgeDI9IjIyIiB5Mj0iMTIiLz4KICA8bGluZSB4MT0iNC41IiB5MT0iNi41IiB4Mj0iMTkuNSIgeTI9IjYuNSIvPgogIDxsaW5lIHgxPSI0LjUiIHkxPSIxNy41IiB4Mj0iMTkuNSIgeTI9IjE3LjUiLz4KPC9zdmc+Cg==)](https://kevinpirnie.com/)

A comprehensive WordPress plugin that generates proper security HTTP response headers, creates Content Security Policy configurations, and sets browser permissions to help protect your website against various security threats.

## Description

The Security Header Generator plugin provides a simplified way to implement security headers for your WordPress website, helping to mitigate attacks such as Cross-Site Scripting (XSS), data injection, and other common web vulnerabilities. The plugin generates appropriate security HTTP response headers and attempts to create a valid Content Security Policy based on your site's configuration.

## Features

### Security Headers
- **Content Security Policy (CSP)** - Comprehensive CSP configuration with presets, report-only mode, and violation reporting
- **Cross-Origin Policies** - Configure Cross-Origin-Embedder-Policy, Cross-Origin-Opener-Policy, and Cross-Origin-Resource-Policy
- **Permissions Policy** - Configure browser feature permissions
- **Access Control Headers** - Configure allowed origins, methods, credentials, request headers, exposed response headers, and preflight cache age
- **Standard Headers** - Configure HSTS, frame and MIME-sniffing protections, and referrer policy
- **Upgrade Insecure Requests** - Upgrade insecure resource requests to HTTPS

### Content Security Policy Directives
- Supported CSP directives include:
  - `script-src`, `style-src`, `img-src`, `font-src`, `connect-src`
  - `child-src`, `manifest-src`, `object-src`, `worker-src`
  - `script-src-elem`, `script-src-attr`, `style-src-elem`, `style-src-attr`
  - `base-uri`, `sandbox`, and more
- Inline and Eval options, plus `unsafe-hashes`, `report-sample`, `strict-dynamic`, and `wasm-unsafe-eval` on applicable directives
- Opt-in per-response nonces for script and style elements

### Browser Permissions
- Configure permissions for modern browser APIs:
  - Camera, microphone, geolocation
  - Accelerometer, gyroscope, magnetometer  
  - USB, serial, HID device access
  - Screen wake lock, idle detection
  - Web share, publickey credentials
  - And many more

### Additional Features
- **Export/Import Settings** - Backup and restore your configurations
- **Documentation** - Built-in help and guidance
- **REST API Support** - Apply CSP headers to WordPress REST API
- **Admin Controls** - Choose whether to apply headers to the WordPress admin

## Installation

### Method 1: WordPress Admin Dashboard
1. Navigate to **Plugins** > **Add New** in your WordPress dashboard
2. Search for "Security Header Generator"
3. Click **Install Now** and then **Activate**

### Method 2: Manual Installation
1. Download the plugin zip file
2. Upload and extract to `/wp-content/plugins/security-header-generator/`
3. Activate the plugin through the **Plugins** menu in WordPress

### Method 3: Upload via Admin
1. Download the plugin zip file
2. Go to **Plugins** > **Add New** > **Upload Plugin**
3. Choose the zip file and click **Install Now**
4. Activate the plugin

## Configuration

### Getting Started
1. After activation, navigate to the plugin settings in your WordPress dashboard
2. Start with the **Standard Headers** tab to configure basic headers
3. Use the **CSP Headers** tab to configure CSP directives
4. Check the **Documentation** tab for detailed guidance

### Content Security Policy Setup

1. In **CSP Headers**, enable **Generate the CSP?**. Choose a preset if you want a starting point. Available presets cover WordPress Core, WooCommerce, page builders, locked-down sites, and development.
2. Enable **Report Only?** to see what the policy would block while your site continues to load normally. If **Upgrade Insecure Requests** is enabled, it is still enforced.
3. To collect violations, enter a **Report To** group name and a **Reporting Endpoint URL**. The plugin sends a `Reporting-Endpoints` header for the group and includes `report-uri` as a fallback.
4. Browse the site, review violations, and allow the sources it needs. Repeat as needed to catch dependencies loaded by scripts, stylesheets, and embeds. Turn off **Report Only?** when you are ready to enforce the policy.

### Inline Script and Style Nonces

Enable **Nonce** on `script-src`, `script-src-elem`, `style-src`, or `style-src-elem`. An explicit `-elem` directive takes precedence over its base directive for elements. **Inline** still adds `'unsafe-inline'`. Browsers that support nonces ignore that keyword when the same directive also contains a nonce.

The plugin adds the nonce to scripts rendered through WordPress's inline script attribute hook. Hardcoded script tags need the nonce added by the code that prints them. WordPress does not automatically add a nonce to inline styles. To enable **Nonce** for styles, print trusted `<style>` tags from your theme or plugin with the current response's nonce:

```php
<style nonce="<?php echo esc_attr(KCP_CSPGEN_Headers::get_csp_nonce()); ?>">
    /* Your trusted CSS */
</style>
```

Nonces apply to elements. Inline event handlers and `style=""` attributes are governed by their attribute directives. The plugin sends `Cache-Control: private, no-store` with nonce-bearing responses. Configure any full-page cache or CDN that can serve HTML before WordPress to bypass those pages.

### Trusted Types

In **CSP Headers**, enable **Require Trusted Types?** to require Trusted Types at supported JavaScript injection sinks. **Trusted Types Policy Names** can independently restrict the policies your theme and plugins may create. Leave that field blank to omit the restriction. Start in **Report Only?** mode and check your site for violations before enforcing. Browsers without Trusted Types support continue applying the rest of your CSP.

## Requirements

- **WordPress**: 6.9 or higher
- **PHP**: 8.2 or higher
- **Tested up to**: WordPress 7.2

## Frequently Asked Questions

### Why do I need this plugin?
This plugin provides a simplified way to set security headers for your website, helping to mitigate various types of attacks and improve your site's security posture.

### What is a Content Security Policy?
A Content Security Policy is an added layer of security that helps detect and mitigate certain types of attacks, including Cross-Site Scripting (XSS) and data injection attacks.

### How can I upgrade insecure resource requests to HTTPS?
In the **Standard Headers** tab, enable "upgrade insecure requests" and save your settings.

### Can I backup my settings?
Yes! Use the **Export/Import Settings** tab to backup and restore your configurations.

### Where can I find documentation?
Built-in documentation is available in the plugin settings under the **Documentation** tab.

## Support

### Community Support
For general support questions, please visit the [WordPress.org plugin support forum](https://wordpress.org/support/plugin/security-header-generator/).

### Professional Support
For complex CSP configurations or professional assistance, contact the developer at: https://kevp.us/contact

**Note**: Due to the complexity and time required for proper CSP configuration, individual CSP setup assistance cannot be provided through the WordPress.org support forums.

## Contributing

The Security Header Generator is open source software. Contributions are welcome!

- **Browse the code**: [Plugin Trac](https://plugins.trac.wordpress.org/browser/security-header-generator/)
- **SVN Repository**: [Security Header Generator SVN](https://plugins.svn.wordpress.org/security-header-generator/)
- **Development Log**: [RSS Feed](https://plugins.trac.wordpress.org/log/security-header-generator/?limit=100&mode=stop_on_copy&format=rss)

### Translation
Help translate the plugin into your language at [WordPress Translate](https://translate.wordpress.org/projects/wp-plugins/security-header-generator).

## Security

This plugin implements security best practices and is regularly updated to maintain compatibility with the latest WordPress versions and security standards. All headers and policies are implemented following current web security guidelines and MDN documentation.

## License

This plugin is licensed under the [MIT License](LICENSE).

---

**Disclaimer**: Proper security header configuration requires careful planning and testing. Always test thoroughly in a staging environment before applying to production sites. The complexity of Content Security Policy means multiple iterations may be required to achieve full compatibility with your site's resources.
