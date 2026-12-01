<?php

/** 
 * Header Processor
 * 
 * Controls and processes the necessary configured headers
 * 
 * @since 7.4
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Security Header Generator
 * 
 */

// We don't want to allow direct access to this
defined('ABSPATH') || die('No direct script access allowed');

// make sure the class doesn't already exist
if (! class_exists('KCP_CSPGEN_Headers')) {

    /** 
     * Class KCP_CSPGEN_Headers
     * 
     * The actual class for generating and processing our headers
     * 
     * @since 7.4
     * @access public
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin's Security Header Generator
     * 
     */
    class KCP_CSPGEN_Headers
    {

        /**
         * Get the CSP nonce for the current response.
         *
         * @access public
         * @return string The base64-encoded CSP nonce.
         */
        public static function get_csp_nonce(): string
        {

            // reuse the same nonce for the header and tags in this response
            static $_nonce = null;

            return $_nonce ??= base64_encode(random_bytes(16));
        }

        /**
         * Validate the Trusted Types policy-name list.
         *
         * @access public
         * @param mixed $_value The configured policy-name list.
         * @return string The validated list or an empty string.
         */
        public static function sanitize_trusted_types_policies(mixed $_value): string
        {

            if (! is_string($_value)) {
                return '';
            }

            // the policy names are case-sensitive and can contain percent signs
            $_value = trim($_value, " \t");
            $_expression = "(?:[A-Za-z0-9#=_/@.%-]+|\\*|'allow-duplicates')";

            return $_value === "'none'" || preg_match("~\\A{$_expression}(?:[ \\t]+{$_expression})*\\z~", $_value)
                ? $_value
                : '';
        }

        /** 
         * kp_process_headers
         * 
         * The method is responsible for processing the headers
         * 
         * @since 7.4
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @return void This method does not return anything
         * 
         */
        public function kp_process_headers(): void
        {

            // implement hook
            do_action('wpsh_pre_headers');

            // add in the front-end headers if we're configured to do so
            $this->add_the_frontend_headers();

            // add in the REST API headers if we're configured to do so
            $this->add_the_restapi_headers();

            // add the admin headers if we're configured to do so
            $this->add_the_admin_headers();

            // implement hook
            do_action('wpsh_post_headers');
        }

        /** 
         * add_the_frontend_headers
         * 
         * The method is responsible for adding the headers to the front end
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @return void This method does not return anything
         * 
         */
        private function add_the_frontend_headers(): void
        {

            // hook into our headers action
            add_action('send_headers', function (): void {

                // get our generated headers
                $_gen_headers = $this->kp_populate_header_array();

                // loop over the generated header and add it
                foreach ($_gen_headers as $_k => $_v) {

                    // try to remove the existing header if there is one
                    header_remove($_k);

                    // add the header, and try to replace the existing header if it exists
                    header($_k . ': ' . $_v, true);
                }

                // implement hook
                do_action('wpsh_send_frontend_headers');
            }, PHP_INT_MIN);
        }

        /** 
         * add_the_restapi_headers
         * 
         * The method is responsible for adding the headers to the REST API
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @return void This method does not return anything
         * 
         */
        private function add_the_restapi_headers(): void
        {

            // hook into the rest api initialization
            add_action('rest_api_init', function (): void {

                // apply_csp_to_rest
                $_apply_to_rest = filter_var(get_our_option('apply_to_rest'), FILTER_VALIDATE_BOOLEAN);

                // if we're actually applying it to the rest API
                if ($_apply_to_rest) {

                    // remove the default CORS headers
                    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');

                    // add in ours
                    add_filter('rest_pre_serve_request', function ($value) {

                        // get our generated headers
                        $_gen_headers = $this->kp_populate_header_array(false);

                        // loop over the generated header and add it
                        foreach ($_gen_headers as $_k => $_v) {

                            // try to remove the existing header if there is one
                            header_remove($_k);

                            // add the header, and try to replace the existing header if it exists
                            header($_k . ': ' . $_v, true);
                        }

                        // return
                        return $value;
                    }, PHP_INT_MAX);
                }

                // implement hook
                do_action('wpsh_send_restapi_headers');
            }, PHP_INT_MAX);
        }

        /** 
         * add_the_admin_headers
         * 
         * The method is responsible for adding the headers to the admin side
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @return void This method does not return anything
         * 
         */
        private function add_the_admin_headers(): void
        {

            // we are, so let's hook into an admin specific action where we can apply them
            add_action('admin_init', function (): void {

                // get our generated headers
                $_gen_headers = $this->kp_populate_header_array();

                // loop over the generated header and add it
                foreach ($_gen_headers as $_k => $_v) {

                    // try to remove the existing header if there is one
                    header_remove($_k);

                    // add the header, and try to replace the existing header if it exists
                    header($_k . ': ' . $_v, true);
                }

                // implement hook
                do_action('wpsh_send_admin_headers');
            }, PHP_INT_MAX);
        }

        /** 
         * kp_populate_header_array
         * 
         * The method is responsible for processing and configuring the headers
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @param bool $_allow_nonce Whether this response can use CSP nonces
         * @return array Returns an array of all headers configured
         * 
         */
        private function kp_populate_header_array(bool $_allow_nonce = true): array
        {

            // setup the return array
            $_ret = array();

            // set the apply to admin flag for the standard security headers
            $_admin_apply = filter_var(get_our_option('apply_to_admin'), FILTER_VALIDATE_BOOLEAN) && is_admin();

            // set the apply to admin flag for the content security headers
            $_admin_csp_apply = filter_var(get_our_option('apply_csp_to_admin'), FILTER_VALIDATE_BOOLEAN) && is_admin();

            // set the apply to admin flag for the feature policy headers
            $_admin_fp_apply = filter_var(get_our_option('apply_fp_to_admin'), FILTER_VALIDATE_BOOLEAN) && is_admin();

            // include STS setting
            $_apply_sts = filter_var(get_our_option('include_sts'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the Strict Transport Security header
            if ($_apply_sts) {

                // the directives are saved under the sts_group wrapper, migrated values may still be flat
                $_sts = (array) (get_our_option('sts_group') ?? array());

                // pull a directive from the group, falling back to the legacy flat key
                $_sts_opt = fn(string $_k) => array_key_exists($_k, $_sts) ? $_sts[$_k] : get_our_option($_k);

                // keep an explicit zero so browsers can clear HSTS
                $_age = $_sts_opt('include_sts_max_age');
                if ((! is_int($_age) && ! is_string($_age)) || ! preg_match('/\A[0-9]+\z/', (string) $_age)) {
                    $_age = 31536000;
                }

                $_include = ($_sts_opt('include_sts_subdomains')) ? 'includeSubdomains;' : '';
                $_preload = ($_sts_opt('include_sts_preload')) ? 'preload;' : '';

                // trim the last semi-colon if needed
                if ($_include && $_preload) {

                    $_extras = rtrim($_include . ' ' . $_preload, ';');
                } else {

                    // if either include or preload, remove the last semi-colon
                    if ($_include) {

                        $_extras = rtrim($_include, ';');
                    } else {

                        $_extras = rtrim($_preload, ';');
                    }
                }

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // set the header with directives
                    $_ret['Strict-Transport-Security'] = ($_extras) ? "max-age=$_age; $_extras" : "max-age=$_age";

                    // implement hook with the header argument
                    do_action('wpsh_sts_header', $_ret['Strict-Transport-Security']);
                }
            }

            // include Options setting
            $_apply_ofs = filter_var(get_our_option('include_ofs'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the from options header
            if ($_apply_ofs) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // set the header with our configured directives
                    $_ret['X-Frame-Options'] = (get_our_option('include_ofs_type')) ? get_our_option('include_ofs_type') : 'DENY';

                    // implement hook with the header argument
                    do_action('wpsh_ofs_header', $_ret['X-Frame-Options']);
                }
            }

            // include ACO setting
            $_apply_aco = filter_var(get_our_option('include_acao'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the access control origin
            if ($_apply_aco) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // setup the origin
                    $_origin = (get_our_option('include_acao_origin')) ?: '*';

                    $_ret['Access-Control-Allow-Origin'] = $_origin;

                    // implement hook with the header argument
                    do_action('wpsh_acao_header', $_ret['Access-Control-Allow-Origin']);
                }
            }

            // include mimesniffing setting
            $_apply_mimesniffing = filter_var(get_our_option('include_mimesniffing'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include nosniff
            if ($_apply_mimesniffing) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    $_ret['X-Content-Type-Options'] = 'nosniff';

                    // implement hook with the header argument
                    do_action('wpsh_mimesniffing_header', $_ret['X-Content-Type-Options']);
                }
            }

            // include referrer setting
            $_apply_rp = filter_var(get_our_option('include_referrer_policy'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include referrer policy
            if ($_apply_rp) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    $_ret['Referrer-Policy'] = (get_our_option('include_referrer_policy_setting')) ? get_our_option('include_referrer_policy_setting') : 'strict-origin';

                    // implement hook with the header argument
                    do_action('wpsh_referrer_header', $_ret['Referrer-Policy']);
                }
            }

            // include download setting
            $_apply_dl = filter_var(get_our_option('include_download_options'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include forced downloads
            if ($_apply_dl) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    $_ret['X-Download-Options'] = 'noopen';

                    // implement hook with the header argument
                    do_action('wpsh_dlopt_header', $_ret['X-Download-Options']);
                }
            }

            // include cross domain origins setting
            $_apply_cdo = filter_var(get_our_option('include_crossdomain'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include cross domain origins
            if ($_apply_cdo) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    $_ret['X-Permitted-Cross-Domain-Policies'] = 'none';

                    // implement hook with the header argument
                    do_action('wpsh_crossdomain_header', $_ret['X-Permitted-Cross-Domain-Policies']);
                }
            }

            // include cross Cross-Origin-Embedder-Policy setting
            $_apply_coep = filter_var(get_our_option('coep'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the Cross-Origin-Embedder-Policy
            if ($_apply_coep) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // append the header
                    $_ret['Cross-Origin-Embedder-Policy'] = (get_our_option('coep_setting')) ? get_our_option('coep_setting') : 'unsafe-none';

                    // implement hook with the header argument
                    do_action('wpsh_coep_header', $_ret['Cross-Origin-Embedder-Policy']);
                }
            }

            // include cross Cross-Origin-Opener-Policy setting
            $_apply_coop = filter_var(get_our_option('coop'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the Cross-Origin-Opener-Policy
            if ($_apply_coop) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // append the header
                    $_ret['Cross-Origin-Opener-Policy'] = (get_our_option('coop_setting')) ? get_our_option('coop_setting') : 'unsafe-none';

                    // implement hook with the header argument
                    do_action('wpsh_coop_header', $_ret['Cross-Origin-Opener-Policy']);
                }
            }

            // include cross Cross-Origin-Resource-Policy setting
            $_apply_corp = filter_var(get_our_option('corp'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the Cross-Origin-Resource-Policy
            if ($_apply_corp) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // append the header
                    $_ret['Cross-Origin-Resource-Policy'] = (get_our_option('corp_setting')) ? get_our_option('corp_setting') : 'same-origin';

                    // implement hook with the header argument
                    do_action('wpsh_corp_header', $_ret['Cross-Origin-Resource-Policy']);
                }
            }

            // include Access-Control-Allow-Methods setting
            $_apply_acam = filter_var(get_our_option('include_acam'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the access control allow methods
            if ($_apply_acam) {

                // make sure this header should be added
                if ($_admin_apply || (! is_admin())) {

                    // get the methods
                    $_methods = (get_our_option('include_acam_methods')) ? get_our_option('include_acam_methods') : array('GET', 'POST', 'HEAD');

                    // convert the array of options to a comma-delimited list
                    $_acam_methods = implode(', ', $_methods);

                    // append the header
                    $_ret['Access-Control-Allow-Methods'] = $_acam_methods;

                    // implement hook with the header argument
                    do_action('wpsh_acam_header', $_ret['Access-Control-Allow-Methods']);
                }
            }

            // include access control allow credentials setting
            $_apply_acac = filter_var(get_our_option('include_acac'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to include the access control allow credentials
            if ($_apply_acac) {

                // browsers reject credentials alongside a wildcard origin, so skip it in that case
                $_wildcard_origin = (($_ret['Access-Control-Allow-Origin'] ?? '') === '*');

                // make sure this header should be added
                if (($_admin_apply || (! is_admin())) && ! $_wildcard_origin) {

                    // append the header... since this is only applicable if it's true
                    $_ret['Access-Control-Allow-Credentials'] = 'true';

                    // implement hook with the header argument
                    do_action('wpsh_acac_header', $_ret['Access-Control-Allow-Credentials']);
                }
            }

            // include Access-Control-Allow-Headers setting
            $_apply_acah = filter_var(get_our_option('include_acah'), FILTER_VALIDATE_BOOLEAN);
            if ($_apply_acah) {
                if ($_admin_apply || (! is_admin())) {
                    $_headers = (get_our_option('include_acah_headers')) ?: 'Content-Type, Authorization';
                    $_ret['Access-Control-Allow-Headers'] = $_headers;

                    // implement hook with the header argument
                    do_action('wpsh_acah_header', $_ret['Access-Control-Allow-Headers']);
                }
            }

            // include Access-Control-Expose-Headers setting
            $_apply_aceh = filter_var(get_our_option('include_aceh'), FILTER_VALIDATE_BOOLEAN);
            if ($_apply_aceh) {
                if ($_admin_apply || (! is_admin())) {
                    $_expose = (get_our_option('include_aceh_headers')) ?: '';
                    if (!empty($_expose)) {
                        $_ret['Access-Control-Expose-Headers'] = $_expose;

                        // implement hook with the header argument
                        do_action('wpsh_aceh_header', $_ret['Access-Control-Expose-Headers']);
                    }
                }
            }

            // include Access-Control-Max-Age setting
            $_apply_acma = filter_var(get_our_option('include_acma'), FILTER_VALIDATE_BOOLEAN);
            if ($_apply_acma) {
                if ($_admin_apply || (! is_admin())) {
                    $_max_age = (get_our_option('include_acma_seconds')) ?: 600;
                    $_ret['Access-Control-Max-Age'] = $_max_age;

                    // implement hook with the header argument
                    do_action('wpsh_acma_header', $_ret['Access-Control-Max-Age']);
                }
            }

            // include cross Feature Policy setting
            $_apply_fp = filter_var(get_our_option('feature_policy'), FILTER_VALIDATE_BOOLEAN);

            // see if we're configured to apply a Feature Policy/Permissions Policy
            if ($_apply_fp) {

                // make sure this header should be added
                if ($_admin_fp_apply || (! is_admin())) {

                    // populate
                    $_ret['Permissions-Policy'] = $this->kp_permissions_policy_builder();
                }
            }

            // if there is a permissions policy, make sure to lose the last ', '
            if (isset($_ret['Permissions-Policy'])) {

                // drop the last ', '
                $_ret['Permissions-Policy'] = rtrim($_ret['Permissions-Policy'], ', ');

                // implement hook with the header argument
                do_action('wpsh_permissions_header', $_ret['Permissions-Policy']);
            }

            // include cross contect securtiy Policy setting
            $_apply_csp = filter_var(get_our_option('generate_csp'), FILTER_VALIDATE_BOOLEAN);

            // check if we're actually generating a content security policy
            if ($_apply_csp) {

                // make sure this header should be added
                if ($_admin_csp_apply || (! is_admin())) {

                    // fire up our chunk holder
                    $_chunk = '';

                    // generate our full CSP, if we're configured to do so
                    $_has_nonce = false;
                    $_chunk .= $this->kp_csp_builder($_allow_nonce, $_has_nonce);

                    // do not let a cache reuse a response nonce
                    if ($_has_nonce) {
                        $_ret['Cache-Control'] = 'private, no-store';
                    }

                    // include cross contect securtiy Policy setting
                    $_apply_upgrade = filter_var(get_our_option('include_upgrade_insecure'), FILTER_VALIDATE_BOOLEAN);

                    // see if we're only reporting violations instead of enforcing them
                    $_report_only = filter_var(get_our_option('csp_report_only'), FILTER_VALIDATE_BOOLEAN);

                    // report-only ignores upgrade-insecure-requests, so it has to go out in an enforced header
                    if ($_report_only) {

                        // add the report-only content security policy header
                        $_ret['Content-Security-Policy-Report-Only'] = $_chunk;

                        // enforce the upgrade on its own if we're configured to
                        if ($_apply_upgrade) {
                            $_ret['Content-Security-Policy'] = 'upgrade-insecure-requests;';
                        }
                    } else {

                        // see if we're configured to upgrade all requests, if so.. append it to the chunk.  IIS doesn't allow duplicate keys
                        if ($_apply_upgrade) {

                            // the iis header
                            $_chunk .= ' upgrade-insecure-requests;';
                        }

                        // add the content security policy header
                        $_ret['Content-Security-Policy'] = $_chunk;
                    }

                    // pair the report-to group name with its endpoint
                    $_report_to = get_our_option('generate_csp_report_to') ?? '';
                    $_endpoint  = get_our_option('generate_csp_reporting_endpoint') ?? '';

                    // only send it when both are configured
                    if (! empty($_report_to) && ! empty($_endpoint)) {
                        $_ret['Reporting-Endpoints'] = sprintf('%s="%s"', $_report_to, esc_url_raw($_endpoint));
                    }

                    // implement hook with the header argument
                    do_action('wpsh_csp_header', $_chunk);
                }
            } else {

                // include cross contect securtiy Policy setting
                $_apply_upgrade = filter_var(get_our_option('include_upgrade_insecure'), FILTER_VALIDATE_BOOLEAN);

                // see if we're configured to upgrade all requests, if so.. append it to the chunk.  IIS doesn't allow duplicate keys
                if ($_apply_upgrade) {

                    // make sure this header should be added
                    if ($_admin_csp_apply || (! is_admin())) {

                        // add the content security policy header
                        $_ret['Content-Security-Policy'] = 'upgrade-insecure-requests;';

                        // implement hook with the header argument
                        do_action('wpsh_upgradesecure_header', 'upgrade-insecure-requests;');
                    }
                }
            }

            // return the generated array
            return $_ret;
        }

        /** 
         * kp_csp_builder
         * 
         * The method is responsible for building the content security policy header string
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @param bool $_allow_nonce Whether this response can use CSP nonces
         * @param bool $_has_nonce Whether the policy includes a nonce
         * @return string Returns the generated string
         * 
         */
        private function kp_csp_builder(bool $_allow_nonce, bool &$_has_nonce): string
        {

            // implement the hook
            do_action('wpsh_pre_csp_generate');

            // setup our return string
            $_ret = '';

            // track whether to add the nonce to WordPress inline script tags
            $_nonce_scripts = false;

            // get the allowed directives
            $_directives = KCP_CSPGEN_Configs::get_csp_directives();

            // Directives that are saved as flat top-level options (not wrapped in a group field)
            $_flat_ids = ['generate_csp_custom_sandbox', 'generate_csp_report_to'];

            // loop the directives
            foreach ($_directives as $_key => $_val) {

                if (in_array($_val['id'], $_flat_ids)) {

                    // Sandbox and report-to are flat fields - read directly
                    $_uris   = get_our_option($_val['id']) ?? '';
                    $_unsafe = array();
                } else {

                    // All other directives are saved under their group wrapper key:
                    // wpsh_settings[csp_group_{id}][{id}]
                    // wpsh_settings[csp_group_{id}][{id}_allow_unsafe][]
                    $_group  = (array) (get_our_option('csp_group_' . $_val['id']) ?? array());
                    $_uris   = $_group[$_val['id']] ?? '';
                    $_unsafe = $_group[$_val['id'] . '_allow_unsafe'] ?? array();
                }

                // none must be the only source expression
                $_unsafe = (array) $_unsafe;
                if (in_array(3, $_unsafe)) {
                    $_ret .= $_key . " 'none'; ";
                    continue;
                }

                // remove extras the browser cannot use on this directive
                $_removed = array();
                if (! in_array($_key, ['default-src', 'script-src'], true)) {
                    $_removed = [2, 7];
                }
                if ($_key === 'script-src-attr') {
                    $_removed[] = 6;
                }

                $_us = $this->manage_extras(array_diff($_unsafe, $_removed));

                // only allow nonces on script and style elements
                if (
                    $_allow_nonce && in_array(8, $_unsafe)
                    && in_array($_key, ['script-src', 'script-src-elem', 'style-src', 'style-src-elem'], true)
                ) {
                    $_us .= " 'nonce-" . self::get_csp_nonce() . "' ";
                    $_has_nonce = true;
                    $_nonce_scripts = $_nonce_scripts || in_array($_key, ['script-src', 'script-src-elem'], true);
                }

                // keep an existing restricted source list from falling back to another directive
                if ($_us === '' && empty($_uris) && array_intersect($_unsafe, $_removed)) {
                    $_us = " 'none' ";
                }

                // append it to the output string only if there is something to append
                if (! empty($_uris)) {

                    // special case: sandbox directive expects an array of tokens
                    if ($_val['id'] == 'generate_csp_custom_sandbox') {

                        $_ret .= is_array($_uris) ? $_key . ' ' . implode(' ', $_uris) . '; ' : '';

                        // nothing else to append for this one
                        continue;
                    }

                    // append the directive
                    $_ret .= $_key . " " . $_us . $this->remove_duplicates((string) $_uris) . "; ";
                } elseif (! empty($_us)) {

                    $_ret .= $_key . " " . $_us . "; ";
                }
            }

            // add the same nonce to inline scripts printed through WordPress
            if ($_nonce_scripts) {
                add_filter('wp_inline_script_attributes', static function (array $_attributes): array {
                    $_attributes['nonce'] = self::get_csp_nonce();

                    return $_attributes;
                });
            }

            // require trusted types at script sinks when enabled
            if (filter_var(get_our_option('csp_require_trusted_types'), FILTER_VALIDATE_BOOLEAN)) {
                $_ret .= "require-trusted-types-for 'script'; ";
            }

            // limit which trusted types policies can be created when configured
            $_policies = self::sanitize_trusted_types_policies(get_our_option('csp_trusted_types_policies'));
            if ($_policies !== '') {
                $_ret .= 'trusted-types ' . $_policies . '; ';
            }

            // the reporting endpoint doubles as a report-uri fallback for browsers without report-to support
            $_endpoint = get_our_option('generate_csp_reporting_endpoint') ?? '';

            // only append it if one is configured
            if (! empty($_endpoint)) {
                $_ret .= sprintf('report-uri %s; ', esc_url_raw($_endpoint));
            }

            // implement the post generation hook
            do_action('wpsh_post_csp_generate', $_ret);

            // return the string
            return $_ret;
        }

        /** 
         * kp_permissions_policy_builder
         * 
         * The method is responsible for building the feature/permission policy header string
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @return string Returns the generated string
         * 
         */
        private function kp_permissions_policy_builder(): string
        {

            // hold a return string
            $_ret = '';

            // get the permissions directives
            $_directives = KCP_CSPGEN_Configs::get_permissions_directives();

            // loop over them
            foreach ($_directives as $_key => $_val) {

                // Each directive is saved under its group wrapper key (e.g. fp_accelerometer)
                // which contains:
                //   fp_{key}            → the radio value (0=none, 1=any, 2=self, 3=source)
                //   fp_{key}_src_domain → the source URL text field
                $_group = (array) (get_our_option($_val['id']) ?? array());

                // skip if this directive has never been configured
                if (empty($_group)) {
                    continue;
                }

                // get the radio directive value, default to any (1)
                $_dir = (int) ($_group['fp_' . $_key] ?? 1);

                // get the source domain
                $_url = $_group['fp_' . $_key . '_src_domain'] ?? '';

                // append the formatted directive
                $_ret .= $this->kp_format_policy_directive($_key, $_dir, $_url) . ', ';
            }

            // return the compiled string, minus the trailing ', '
            return rtrim($_ret, ', ');
        }

        /** 
         * kp_format_policy_directive
         * 
         * The method is responsible for generating the actual policy based on it's settings configured
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @param string $_policy The policy to generate
         * @param int $_directive The directive to implement
         * @param string $_url The url to include if necessary
         * 
         * @return string Returns the generated string
         * 
         */
        private function kp_format_policy_directive(string $_policy, int $_directive, ?string $_url = ''): string
        {

            // use a switch
            switch ($_directive) {
                case 0: // none
                    return "$_policy=()";
                    break;
                case 1: // any
                    return "$_policy=*";
                    break;
                case 2: // self
                    return "$_policy=(self)";
                    break;
                case 3: // source
                    return "$_policy=($_url)";
                    break;
                default: // any
                    return "$_policy=*";
                    break;
            }
        }

        /** 
         * remove_duplicates
         * 
         * The method is responsible for removing duplicates from the generated strings
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @param string $_str The original string
         * 
         * @return string Returns the generated string
         * 
         */
        protected function remove_duplicates(string $_str): string
        {

            // remove the duplicate strings
            $_str = implode(' ', array_unique(explode(' ', $_str)));

            // return 
            return $_str;
        }

        /** 
         * manage_extras
         * 
         * The method is responsible for properly formatting the "extras" string
         * 
         * @since 7.4
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Security Header Generator
         * 
         * @param array $_extras The extras array
         * 
         * @return string Returns the generated string
         * 
         */
        protected function manage_extras(array $_extras): string
        {

            // hold a returnable string
            $_us = '';

            // check if the unsafe is not empty
            if (is_array($_extras)) {

                // check for none
                if (in_array(3, $_extras)) {

                    // append
                    $_us .= " 'none' ";
                } else {

                    // check for the unsafe hashes
                    if (in_array(4, $_extras)) {

                        // append
                        $_us .= " 'unsafe-hashes' ";
                    }

                    // check for the report sample
                    if (in_array(5, $_extras)) {

                        // append
                        $_us .= " 'report-sample' ";
                    }

                    // check for the strict dynamic
                    if (in_array(6, $_extras)) {

                        // append
                        $_us .= " 'strict-dynamic' ";
                    }

                    // check for the wasm unsafe eval
                    if (in_array(7, $_extras) && ! in_array(2, $_extras)) {

                        // append
                        $_us .= " 'wasm-unsafe-eval' ";
                    }

                    // check for the self
                    if (in_array(0, $_extras)) {

                        // append
                        $_us .= " 'self' ";
                    }

                    // check for the unsafe inline
                    if (in_array(1, $_extras)) {

                        // append
                        $_us .= " 'unsafe-inline' ";
                    }

                    // check for the unsafe eval
                    if (in_array(2, $_extras)) {

                        // append
                        $_us .= " 'unsafe-eval' ";
                    }
                }
            }

            // return the string
            return $_us;
        }
    }
}
