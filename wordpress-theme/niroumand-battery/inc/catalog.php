<?php
/**
 * Catalog system (v2.3.0) — product specs, shop filters, admin meta fields,
 * info pages (battery finder / FAQ / warranty / brands / offers / about / contact).
 *
 * Only verified data is stored/shown: specs are read from product meta and
 * empty fields are hidden everywhere (never invented).
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

/* ----------------------------------------------------------------------
 * Product specs helper
 * ------------------------------------------------------------------- */

/**
 * Ordered spec rows for a product. Empty values are omitted.
 *
 * @param int|WC_Product $product Product ID or object.
 * @return array<string,string> Label (FA) => value (FA digits where numeric).
 */
function niroumand_get_product_specs($product) {
    $pid = $product instanceof WC_Product ? $product->get_id() : (int) $product;
    if (!$pid) {
        return array();
    }
    $get = function ($key) use ($pid) {
        $v = get_post_meta($pid, $key, true);
        return is_string($v) ? trim($v) : $v;
    };
    $ah       = (int) $get('_nb_capacity_ah');
    $cca      = (int) $get('_nb_cca');
    $warranty = (int) $get('_nb_warranty_months');
    $sku      = '';
    if (class_exists('WooCommerce')) {
        $p = wc_get_product($pid);
        $sku = $p ? (string) $p->get_sku() : '';
    }

    $rows = array();
    $brand = (string) $get('_nb_brand');
    if ($brand !== '') $rows['برند'] = $brand;
    if ($ah > 0) $rows['ظرفیت'] = niroumand_fa_digits($ah) . ' آمپر ساعت';
    $voltage = (string) $get('_nb_voltage');
    if ($voltage !== '') $rows['ولتاژ نامی'] = $voltage;
    $type = (string) $get('_nb_battery_type');
    if ($type !== '') $rows['نوع باتری'] = $type;
    $tech = (string) $get('_nb_technology');
    if ($tech !== '') $rows['تکنولوژی'] = $tech;
    if ($cca > 0) $rows['جریان استارت سرد (CCA)'] = niroumand_fa_digits($cca);
    $pol = (string) $get('_nb_polarity');
    if ($pol !== '') $rows['آرایش قطب‌ها'] = $pol;
    $dim = (string) $get('_nb_dimensions');
    if ($dim !== '') $rows['ابعاد'] = $dim;
    $weight = (string) $get('_nb_weight');
    if ($weight !== '') $rows['وزن'] = $weight;
    $climate = (string) $get('_nb_climate');
    if ($climate !== '') $rows['اقلیم کاری'] = $climate;
    if ($warranty > 0) $rows['مدت گارانتی'] = niroumand_fa_digits($warranty) . ' ماه';
    if ($sku !== '') $rows['کد محصول'] = $sku;
    return $rows;
}

/**
 * Fill brand/type/technology defaults for catalog products (only when empty,
 * so admin edits are never overwritten).
 */
function niroumand_sync_catalog_meta() {
    if (!function_exists('wc_get_product_id_by_sku')) {
        return;
    }
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        if (!$pid) {
            continue;
        }
        $defaults = array(
            '_nb_brand'        => 'باتری نیرومند',
            '_nb_battery_type' => 'سیلد کلسیمی',
            '_nb_technology'   => 'سیلد کلسیمی (L3)',
            '_nb_voltage'      => '۱۲ ولت',
        );
        foreach ($defaults as $key => $value) {
            if ('' === trim((string) get_post_meta($pid, $key, true))) {
                update_post_meta($pid, $key, $value);
            }
        }
    }
}

/* ----------------------------------------------------------------------
 * Admin meta box — editable product specs (no code changes needed)
 * ------------------------------------------------------------------- */

function niroumand_product_spec_fields() {
    return array(
        '_nb_brand'          => 'برند',
        '_nb_battery_type'   => 'نوع باتری (مثلاً سیلد کلسیمی)',
        '_nb_technology'     => 'تکنولوژی',
        '_nb_capacity_ah'    => 'ظرفیت (آمپر ساعت)',
        '_nb_voltage'        => 'ولتاژ نامی',
        '_nb_cca'            => 'جریان استارت سرد CCA',
        '_nb_warranty_months' => 'مدت گارانتی (ماه)',
        '_nb_polarity'       => 'آرایش قطب‌ها',
        '_nb_dimensions'     => 'ابعاد (میلی‌متر)',
        '_nb_weight'         => 'وزن (کیلوگرم)',
        '_nb_climate'        => 'اقلیم کاری',
    );
}

add_action('add_meta_boxes', function () {
    add_meta_box(
        'niroumand-specs',
        'مشخصات فنی باتری نیرومند',
        'niroumand_render_specs_meta_box',
        'product',
        'normal',
        'default'
    );
});

function niroumand_render_specs_meta_box($post) {
    wp_nonce_field('niroumand_specs_save', 'niroumand_specs_nonce');
    echo '<table class="form-table"><tbody>';
    foreach (niroumand_product_spec_fields() as $key => $label) {
        $value = (string) get_post_meta($post->ID, $key, true);
        printf(
            '<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s" class="regular-text"></td></tr>',
            esc_attr($key),
            esc_html($label),
            esc_attr($value)
        );
    }
    echo '</tbody></table>';
    echo '<p class="description">فقط مقادیری را وارد کنید که از کاتالوگ رسمی محصول تأیید شده‌اند؛ خالی‌ها در سایت نمایش داده نمی‌شوند.</p>';
}

add_action('save_post_product', function ($post_id) {
    if (!isset($_POST['niroumand_specs_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['niroumand_specs_nonce'])), 'niroumand_specs_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    foreach (array_keys(niroumand_product_spec_fields()) as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }
});

/* ----------------------------------------------------------------------
 * Shop filters (v2.3.0) — sidebar filters modify the main Woo query.
 * Params: nb_ah[], nb_type, nb_brand, nb_car, nb_min, nb_max, nb_sort
 * ------------------------------------------------------------------- */

function niroumand_shop_filter_params() {
    $get = function ($key) {
        return isset($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
    };
    $ah = array();
    if (isset($_GET['nb_ah']) && is_array($_GET['nb_ah'])) {
        foreach (wp_unslash($_GET['nb_ah']) as $v) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
            $n = absint($v);
            if ($n > 0) $ah[] = $n;
        }
    }
    return array(
        'ah'    => $ah,
        'type'  => $get('nb_type'),
        'brand' => $get('nb_brand'),
        'car'   => $get('nb_car'),
        'min'   => (int) str_replace(',', '', $get('nb_min')),
        'max'   => (int) str_replace(',', '', $get('nb_max')),
        'sort'  => $get('nb_sort'),
    );
}

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if (!(function_exists('is_shop') && (is_shop() || is_tax('product_cat')))) {
        return;
    }
    $f = niroumand_shop_filter_params();
    $meta = array();

    $ahs = $f['ah'];
    if ($f['car'] !== '') {
        foreach (niroumand_get_car_profiles() as $profile) {
            if ($profile['id'] === $f['car']) {
                $ahs = array((int) $profile['baseAh']);
                break;
            }
        }
    }
    if (!empty($ahs)) {
        $meta[] = array('key' => '_nb_capacity_ah', 'value' => $ahs, 'compare' => 'IN', 'type' => 'NUMERIC');
    }
    if ($f['type'] !== '' && $f['type'] !== 'all') {
        $meta[] = array('key' => '_nb_battery_type', 'value' => $f['type'], 'compare' => 'LIKE');
    }
    if ($f['brand'] !== '' && $f['brand'] !== 'all') {
        $meta[] = array('key' => '_nb_brand', 'value' => $f['brand'], 'compare' => '=');
    }
    if ($f['min'] > 0 || $f['max'] > 0) {
        $price = array('key' => '_price', 'type' => 'NUMERIC');
        if ($f['min'] > 0 && $f['max'] > 0) {
            $price += array('value' => array($f['min'], $f['max']), 'compare' => 'BETWEEN');
        } elseif ($f['min'] > 0) {
            $price += array('value' => $f['min'], 'compare' => '>=');
        } else {
            $price += array('value' => $f['max'], 'compare' => '<=');
        }
        $meta[] = $price;
    }
    if (!empty($meta)) {
        if (count($meta) > 1) {
            $meta['relation'] = 'AND';
        }
        $query->set('meta_query', $meta);
    }

    switch ($f['sort']) {
        case 'price_low':
            $query->set('orderby', 'meta_value_num');
            $query->set('meta_key', '_price');
            $query->set('order', 'ASC');
            break;
        case 'price_high':
            $query->set('orderby', 'meta_value_num');
            $query->set('meta_key', '_price');
            $query->set('order', 'DESC');
            break;
        case 'bestselling':
            $query->set('orderby', 'meta_value_num');
            $query->set('meta_key', 'total_sales');
            $query->set('order', 'DESC');
            break;
        case 'newest':
            $query->set('orderby', 'date');
            $query->set('order', 'DESC');
            break;
        default:
            break; // relevant = WooCommerce default ordering
    }
});

/* ----------------------------------------------------------------------
 * Iranian provinces (delivery location only — never used for compatibility)
 * ------------------------------------------------------------------- */
function niroumand_get_ir_provinces() {
    return array(
        'آذربایجان شرقی', 'آذربایجان غربی', 'اردبیل', 'اصفهان', 'البرز', 'ایلام', 'بوشهر',
        'تهران', 'چهارمحال و بختیاری', 'خراسان جنوبی', 'خراسان رضوی', 'خراسان شمالی',
        'خوزستان', 'زنجان', 'سمنان', 'سیستان و بلوچستان', 'فارس', 'قزوین', 'قم',
        'کردستان', 'کرمان', 'کرمانشاه', 'کهگیلویه و بویراحمد', 'گلستان', 'گیلان',
        'لرستان', 'مازندران', 'مرکزی', 'هرمزگان', 'همدان', 'یزد',
    );
}

/* ----------------------------------------------------------------------
 * Info pages — create once (if missing) with their templates
 * ------------------------------------------------------------------- */
function niroumand_seed_info_pages() {
    $pages = array(
        array('battery-finder', 'انتخاب باتری بر اساس خودرو', 'page-battery-finder.php', '<!-- انتخاب باتری بر اساس خودرو -->'),
        array('faq', 'سوالات متداول', 'page-faq.php', '<!-- سوالات متداول -->'),
        array('warranty', 'گارانتی و پشتیبانی', 'page-warranty.php', '<!-- گارانتی و پشتیبانی -->'),
        array('brands', 'برندهای باتری', 'page-brands.php', '<!-- برندهای باتری -->'),
        array('special-offers', 'پیشنهادهای ویژه', 'page-special-offers.php', '<!-- پیشنهادهای ویژه -->'),
        array('about', 'درباره ما', 'page-about.php', '<!-- درباره ما -->'),
        array('contact', 'تماس با ما', 'page-contact.php', '<!-- تماس با ما -->'),
        array('consult', 'تماس با مشاور', 'page-consult.php', '<!-- تماس با مشاور -->'),
    );
    foreach ($pages as $p) {
        list($slug, $title, $template, $content) = $p;
        if (get_page_by_path($slug)) {
            continue;
        }
        $id = wp_insert_post(array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => $content,
        ));
        if ($id && !is_wp_error($id)) {
            update_post_meta($id, '_wp_page_template', $template);
        }
    }

    /* Blog posts page (v2.4.0): /blog/ renders index.php via is_home(). */
    $blog = get_page_by_path('blog');
    if (!$blog) {
        $blog_id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => 'مجله باتری نیرومند',
            'post_name' => 'blog',
            'post_content' => '',
        ));
        $blog = $blog_id && !is_wp_error($blog_id) ? get_post($blog_id) : null;
    }
    if ($blog && (int) get_option('page_for_posts', 0) === 0) {
        update_option('page_for_posts', $blog->ID);
    }
    /* The posts page only takes effect when the front page is a static page.
       The theme renders the homepage from front-page.php either way, so when
       show_on_front is not "page" yet, point it at a dedicated home page. */
    if (get_option('show_on_front') !== 'page') {
        $front = get_page_by_path('home');
        if (!$front) {
            $front_id = wp_insert_post(array(
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_title' => 'صفحه اصلی',
                'post_name' => 'home',
                'post_content' => '',
            ));
            $front = $front_id && !is_wp_error($front_id) ? get_post($front_id) : null;
        }
        if ($front) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $front->ID);
            if ($blog) {
                update_option('page_for_posts', $blog->ID);
            }
        }
    }
}

/* ----------------------------------------------------------------------
 * Contact form (admin_post, validated, mailed to the site admin)
 * ------------------------------------------------------------------- */
add_action('admin_post_nopriv_nb_contact_form', 'niroumand_handle_contact_form');
add_action('admin_post_nb_contact_form', 'niroumand_handle_contact_form');
function niroumand_handle_contact_form() {
    $page = isset($_POST['nb_return']) ? esc_url_raw(wp_unslash($_POST['nb_return'])) : home_url('/contact/');
    $fail = add_query_arg('contact_result', 'error', $page);
    if (!isset($_POST['nb_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nb_contact_nonce'])), 'nb_contact_form')) {
        wp_safe_redirect($fail);
        exit;
    }
    $name  = isset($_POST['nb_name']) ? sanitize_text_field(wp_unslash($_POST['nb_name'])) : '';
    $phone = isset($_POST['nb_phone']) ? sanitize_text_field(wp_unslash($_POST['nb_phone'])) : '';
    $msg   = isset($_POST['nb_message']) ? sanitize_textarea_field(wp_unslash($_POST['nb_message'])) : '';
    if ($name === '' || $msg === '' || !preg_match('/^[\d+\s-]{10,15}$/', niroumand_en_digits($phone))) {
        wp_safe_redirect($fail);
        exit;
    }
    $sent = wp_mail(
        get_option('admin_email'),
        'پیام جدید از فرم تماس باتری نیرومند — ' . $name,
        "نام: {$name}\nشماره تماس: {$phone}\n\n{$msg}",
        array('Reply-To: ' . $name)
    );
    wp_safe_redirect(add_query_arg('contact_result', $sent ? 'sent' : 'error', $page));
    exit;
}

/* ----------------------------------------------------------------------
 * Vehicle database admin (v2.4.0) — profiles editable without code edits.
 * Stored in the niroumand_car_profiles option; coded defaults are the
 * fallback and can be restored with one click.
 * ------------------------------------------------------------------- */
add_action('admin_menu', function () {
    add_submenu_page(
        'niroumand-setup',
        'بانک خودروها و سازگاری باتری',
        'بانک خودروها',
        'manage_options',
        'niroumand-car-profiles',
        'niroumand_render_car_profiles_page'
    );
}, 20);

function niroumand_render_car_profiles_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }
    $notice = '';
    if (isset($_GET['profiles_saved'])) {
        $notice = 'بانک خودروها ذخیره شد و در محاسبه‌گر، فایندر و فیلتر فروشگاه اعمال می‌شود.';
    } elseif (isset($_GET['profiles_reset'])) {
        $notice = 'بانک خودروها به مقادیر پیش‌فرض کد برگشت.';
    }
    $current = niroumand_get_car_profiles();
    $json = wp_json_encode($current, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    ?>
    <div class="wrap" dir="rtl" style="font-family: Tahoma, sans-serif; max-width: 900px;">
        <h1>بانک خودروها و سازگاری باتری</h1>
        <p>هر ردیف یک خودرو است: <code>id</code> یکتا (انگلیسی)، <code>brand</code> سازنده، <code>model</code> مدل، <code>baseAh</code> ظرفیت پایهٔ تأییدشده (مطابق ظرفیت یکی از محصولات فعال)، <code>polarity</code> قطبیت و <code>note</code> یادداشت فنی. فقط خودروهایی را وارد کنید که سازگاری‌شان تأیید شده است؛ داده نادرست یعنی پیشنهاد باتری اشتباه به مشتری.</p>
        <?php if ($notice !== '') : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html($notice); ?></p></div>
        <?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="nb_save_car_profiles">
            <?php wp_nonce_field('nb_car_profiles_save', 'nb_car_profiles_nonce'); ?>
            <textarea name="nb_car_profiles_json" dir="ltr" rows="22" style="width:100%; font-family: Consolas, monospace;"><?php echo esc_textarea($json); ?></textarea>
            <p>
                <button type="submit" class="button button-primary">ذخیره بانک خودروها</button>
                <button type="submit" name="nb_profiles_reset" value="1" class="button">بازگشت به پیش‌فرض کد</button>
            </p>
        </form>
    </div>
    <?php
}

add_action('admin_post_nb_save_car_profiles', function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }
    check_admin_referer('nb_car_profiles_save', 'nb_car_profiles_nonce');
    $redirect = admin_url('admin.php?page=niroumand-car-profiles');
    if (isset($_POST['nb_profiles_reset'])) {
        delete_option('niroumand_car_profiles');
        wp_safe_redirect(add_query_arg('profiles_reset', '1', $redirect));
        exit;
    }
    $raw = isset($_POST['nb_car_profiles_json']) ? wp_unslash($_POST['nb_car_profiles_json']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    $decoded = json_decode($raw, true);
    $clean = niroumand_sanitize_car_profiles(is_array($decoded) ? $decoded : array());
    if (!empty($clean)) {
        update_option('niroumand_car_profiles', $clean);
        wp_safe_redirect(add_query_arg('profiles_saved', '1', $redirect));
    } else {
        wp_safe_redirect(add_query_arg('profiles_error', '1', $redirect));
    }
    exit;
});

/* ----------------------------------------------------------------------
 * Product search suggestions (v2.4.0) — read-only, rate-limited by length
 * ------------------------------------------------------------------- */
function niroumand_search_suggest() {
    $q = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
    $q = trim(niroumand_en_digits($q));
    if (mb_strlen($q, 'UTF-8') < 2 || !class_exists('WooCommerce')) {
        wp_send_json(array('items' => array()));
    }
    $meta_or = array('relation' => 'OR');
    $meta_or[] = array('key' => '_nb_brand', 'value' => $q, 'compare' => 'LIKE');
    $meta_or[] = array('key' => '_nb_capacity_ah', 'value' => $q, 'compare' => '=');
    $meta_or[] = array('key' => '_sku', 'value' => $q, 'compare' => 'LIKE');
    $found = array();
    $by_title = new WP_Query(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        's' => $q,
        'orderby' => 'title',
        'order' => 'ASC',
    ));
    foreach ($by_title->posts as $post) {
        $found[$post->ID] = $post;
    }
    $by_meta = new WP_Query(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'meta_query' => $meta_or,
        'orderby' => 'title',
        'order' => 'ASC',
    ));
    foreach ($by_meta->posts as $post) {
        $found[$post->ID] = $post;
    }
    $items = array();
    foreach (array_slice(array_values($found), 0, 6) as $post) {
        $product = wc_get_product($post->ID);
        if (!$product) {
            continue;
        }
        $items[] = array(
            'title' => $product->get_name(),
            'url' => get_permalink($post->ID),
            'price' => niroumand_price_text((float) $product->get_price()),
        );
    }
    wp_send_json(array('items' => $items));
}
add_action('wp_ajax_nb_search_suggest', 'niroumand_search_suggest');
add_action('wp_ajax_nopriv_nb_search_suggest', 'niroumand_search_suggest');
