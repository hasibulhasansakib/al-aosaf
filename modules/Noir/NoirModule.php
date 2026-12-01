<?php
declare(strict_types=1);

namespace Alaosaf\Modules\Noir;

use Alaosaf\Interfaces\ModuleInterface;

/**
 * Aosaf Noir: the homepage look (black + brass) on every page, plus one native footer.
 *
 * - One small cached stylesheet (noir.css) for the shop pages' colours/buttons and the footer.
 * - The footer is printed straight from wp_footer (no Elementor footer template, no shortcode,
 *   no jQuery, no extra requests), so the Elementor footer location and the old footer assets are not loaded.
 * - Option aa_noir_mode: off | preview (only with ?aa_noir=1) | on.   Rollback = set it to off.
 * - Never on CartFlows landing steps.
 */
class NoirModule implements ModuleInterface {

    private static ?bool $active = null;

    public static function active(): bool {
        if (self::$active !== null) {
            return self::$active;
        }
        if (is_admin() || wp_doing_ajax()) {
            return self::$active = false;
        }
        $mode = (string) get_option('aa_noir_mode', 'off');
        if ($mode === 'off') {
            return self::$active = false;
        }
        if ($mode === 'preview' && empty($_GET['aa_noir'])) { // phpcs:ignore WordPress.Security.NonceVerification
            return self::$active = false;
        }
        return self::$active = true;
    }

    public function init(): void {
        add_action('wp', [$this, 'boot']);
    }

    /** After the main query we know the page, so decide once. */
    public function boot(): void {
        if (!self::active() || is_singular('cartflows_step')) {
            self::$active = false;
            return;
        }
        add_filter('body_class', static function (array $c): array {
            $c[] = 'aa-noir';
            // cart / checkout / account: light work area (forms), same dark header + footer and brass accents
            // by page id (not is_account_page() / is_cart(): other modules and shortcodes can make those true elsewhere).
            // Pages designed by hand in Elementor (About, Contact...) are light designs too.
            if (is_page() && !in_array('at-page', $c, true)) {
                $pid = (int) get_queried_object_id();
                $special = function_exists('wc_get_page_id')
                    ? array_filter([(int) wc_get_page_id('cart'), (int) wc_get_page_id('checkout'), (int) wc_get_page_id('myaccount')])
                    : [];
                if ($pid > 0 && (in_array($pid, $special, true) || get_post_meta($pid, '_elementor_edit_mode', true) === 'builder')) {
                    $c[] = 'aa-light';
                }
            }
            return $c;
        });
        // Checkout errors in plain Bangla ("Billing আপনার নাম is a required field." -> "আপনার নাম দিতে হবে।")
        add_filter('woocommerce_checkout_required_field_notice', static function ($notice, $label) {
            $label = trim((string) preg_replace('/^(Billing|Shipping)\s+/u', '', wp_strip_all_tags((string) $label)));
            return $label !== '' ? $label . ' দিতে হবে।' : $notice;
        }, 10, 2);
        add_action('wp_head', [$this, 'seoHead'], 3);
        add_action('wp_footer', [$this, 'productSchema'], 5);
        add_action('wp_enqueue_scripts', [$this, 'assets'], 40);
        add_action('wp_footer', [$this, 'footer'], 5);

        // The old footer (Elementor footer template + its shortcode + jQuery script) is not needed any more.
        // Elementor's theme builder gets no footer template (id 0 = "not published"), so it prints nothing and loads no footer CSS.
        add_filter('elementor/theme/get_location_templates/template_id', static function ($id, $location) {
            return $location === 'footer' ? 0 : $id;
        }, 10, 2);
        add_action('get_footer', static function (): void {
            add_filter('hello_elementor_header_footer', '__return_false'); // the theme's own fallback footer
        });
        add_action('wp_enqueue_scripts', static function (): void {
            wp_dequeue_style('aa-footer-css');
            wp_dequeue_script('aa-footer-js');
        }, 99);

        // Web fonts must never block the first paint.
        add_filter('style_loader_tag', static function (string $tag, string $handle): string {
            if ($handle !== 'aa-atelier-fonts') {
                return $tag;
            }
            $async = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $tag);
            return $async . '<noscript>' . $tag . '</noscript>';
        }, 10, 2);
        add_action('wp_head', static function (): void {
            echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n" . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        }, 1);
    }

    /** Shop / category pages had no description and no canonical URL (filters like ?orderby= made many duplicates). */
    public function seoHead(): void {
        if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || !function_exists('is_shop')) {
            return;
        }
        $canonical = '';
        $desc = '';
        if (is_product_category() || is_product_tag()) {
            $t = get_queried_object();
            if ($t instanceof \WP_Term) {
                $canonical = (string) get_term_link($t);
                $desc = trim(wp_strip_all_tags((string) term_description($t->term_id)));
                if ($desc === '') {
                    $desc = $t->name . ' — Aosaf থেকে কিনুন অরিজিনাল ও প্রিমিয়াম মানের পণ্য। সারা বাংলাদেশে ক্যাশ অন ডেলিভারি, হাতে পেয়ে চেক করে টাকা দিন।';
                }
            }
        } elseif (is_shop() && !is_search()) {
            $canonical = (string) wc_get_page_permalink('shop');
            $desc = 'Aosaf-এর সব পণ্য: প্রিমিয়াম পাঞ্জাবি, অরিজিনাল ঘড়ি ও মেনস ফ্যাশন। সারা বাংলাদেশে ক্যাশ অন ডেলিভারি।';
        } elseif (is_search()) {
            echo '<meta name="robots" content="noindex,follow">' . "\n";
        }
        // filtered / sorted views already get a canonical (and noindex) from hs-seo-fixes: never print a second one
        if ($canonical !== '' && !(function_exists('hs_seo_is_filtered') && hs_seo_is_filtered())) {
            $paged = (int) get_query_var('paged');
            if ($paged > 1) {
                $canonical = trailingslashit($canonical) . 'page/' . $paged . '/';
            }
            echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
        }
        if ($desc !== '') {
            echo '<meta name="description" content="' . esc_attr(mb_substr($desc, 0, 300)) . '">' . "\n";
        }
    }

    /** The custom product template skips WooCommerce's own hook, so no Product structured data was printed. */
    public function productSchema(): void {
        if (!function_exists('is_product') || !is_product() || !function_exists('WC') || !WC()->structured_data) {
            return;
        }
        $product = wc_get_product(get_queried_object_id());
        if (!$product) {
            return;
        }
        $GLOBALS['product'] = $product;
        WC()->structured_data->generate_product_data(); // WooCommerce prints it later in wp_footer (priority 10)
    }

    public function assets(): void {
        $f = AA_PLUGIN_DIR . 'modules/Noir/assets/noir.css';
        wp_enqueue_style('aa-noir', AA_PLUGIN_URL . 'modules/Noir/assets/noir.css', ['aa-atelier-skin'], (string) @filemtime($f));
        if ($face = $this->bengaliFontFace()) {
            wp_add_inline_style('aa-noir', $face);
        }
    }

    /** Self-hosted Noto Sans Bengali (house font) from uploads/aosaf-fonts, when present: no Google round-trip for Bangla text. */
    private function bengaliFontFace(): string {
        $up = wp_upload_dir();
        $dir = trailingslashit($up['basedir']) . 'aosaf-fonts/';
        $url = trailingslashit(set_url_scheme($up['baseurl'])) . 'aosaf-fonts/';
        if (!file_exists($dir . 'noto-sans-bengali-bengali.woff2')) {
            return '';
        }
        return "@font-face{font-family:'AT Bengali';font-style:normal;font-weight:100 900;font-display:swap;src:url('{$url}noto-sans-bengali-bengali.woff2') format('woff2');unicode-range:U+0951-0952,U+0964-0965,U+0980-09FE,U+1CD0,U+1CD2,U+1CD5-1CD6,U+1CD8,U+1CE1,U+1CEA,U+1CED,U+1CF2,U+1CF5-1CF7,U+200C-200D,U+20B9,U+25CC,U+A8F1;}";
    }

    /** Footer data: brand settings first, sensible defaults second; the link lists are cached for a day. */
    private function data(): array {
        $b = (array) get_option('aa_brand_settings', []);
        $real = static function ($v, string $fallback): string {
            $v = trim((string) $v);
            return ($v === '' || $v === '#') ? $fallback : $v;
        };
        $phone = preg_replace('/[^\d+]/', '', (string) ($b['contact_phone'] ?? '')) ?: '01732698833';
        $wa    = preg_replace('/\D/', '', (string) ($b['contact_whatsapp'] ?? '')) ?: preg_replace('/\D/', '', $phone);
        if (strpos($wa, '88') !== 0) {
            $wa = '88' . $wa;
        }
        $cached = get_transient('aa_noir_footer_links');
        if (!is_array($cached)) {
            $cached = ['shop' => [], 'policy' => []];
            $cats = ['panjabi' => 'পাঞ্জাবি', 'watch' => 'ঘড়ি (Watch)', 'waistcoat' => 'ওয়েস্টকোট', 'baby-dress' => 'কিডস'];
            $cached['shop'][] = [function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'), 'সব পণ্য'];
            foreach ($cats as $slug => $label) {
                $t = get_term_by('slug', $slug, 'product_cat');
                if ($t && !is_wp_error($t) && $t->count > 0) {
                    $cached['shop'][] = [get_term_link($t), $label];
                }
            }
            if (class_exists('\Alaosaf\Modules\Deals\DealsSchema') && ($o = \Alaosaf\Modules\Deals\DealsSchema::pageId()) && get_post_status($o) === 'publish') {
                $cached['shop'][] = [get_permalink($o), 'অফার'];
            }
            foreach (['refund_returns' => 'রিটার্ন ও রিফান্ড', 'privacy-policy' => 'প্রাইভেসি পলিসি', 'terms-of-service' => 'শর্তাবলি', 'data-deletion' => 'ডেটা ডিলিট', 'about-us' => 'আমাদের সম্পর্কে', 'contact-us' => 'যোগাযোগ'] as $slug => $label) {
                $p = get_page_by_path($slug);
                if ($p && $p->post_status === 'publish') {
                    $cached['policy'][] = [get_permalink($p), $label];
                }
            }
            set_transient('aa_noir_footer_links', $cached, DAY_IN_SECONDS);
        }
        return [
            'name'    => (string) ($b['general_business_name'] ?? 'Aosaf'),
            'tagline' => (string) ($b['general_tagline'] ?? ''),
            'logo'    => (string) ($b['branding_primary_logo'] ?? ''),
            'phone'   => $phone,
            'email'   => sanitize_email((string) ($b['contact_email'] ?? '')),
            'address' => (string) ($b['contact_address'] ?? ''),
            'hours'   => (string) ($b['contact_hours'] ?? ''),
            'fb'      => $real($b['social_facebook'] ?? '', 'https://www.facebook.com/profile.php?id=437269269451196'),
            'ig'      => $real($b['social_instagram'] ?? '', 'https://www.instagram.com/alaos_af/'),
            'wa'      => 'https://wa.me/' . $wa,
            'shop'    => $cached['shop'],
            'policy'  => $cached['policy'],
        ];
    }

    public function footer(): void {
        $d = $this->data();
        include __DIR__ . '/Views/footer.php';
    }

    public function getModuleId(): string {
        return 'noir';
    }
}
