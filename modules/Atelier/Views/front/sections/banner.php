<?php
/** @var array $d @var \Alaosaf\Modules\Atelier\AtelierView $v */
if (!defined('ABSPATH')) exit;

/* Category slides: each slide shows one of its category's newest products (whole photo as a framed card over a
   blurred copy of itself). The server picks one per 3-hour window; the browser moves on to another product each
   time the slide comes back. New products join automatically (product lists are cached and flushed on save). */
$slides = [];
foreach ((array) ($d['slides'] ?? []) as $sl) {
    $term = !empty($sl['cat']) ? get_term((int) $sl['cat'], 'product_cat') : null;
    if (!$term || is_wp_error($term)) continue;
    $pool = [];
    foreach ($v->productIds('cat', [(int) $term->term_id], [], 24, true) as $pid) {
        $p = function_exists('wc_get_product') ? wc_get_product($pid) : null;
        $thumb = (int) get_post_thumbnail_id($pid);
        if (!$p || !$thumb) continue;
        $meta = wp_get_attachment_metadata($thumb);
        if ((int) ($meta['width'] ?? 0) < 600) continue;
        $price = (float) $p->get_price();
        $pool[] = ['i' => (string) wp_get_attachment_image_url($thumb, 'large'), 'n' => wp_strip_all_tags($p->get_name()),
            'p' => $price > 0 ? '৳' . number_format($price) : '', 'u' => (string) get_permalink($pid)];
        if (count($pool) >= 8) break;
    }
    if (!$pool) continue;
    $link = get_term_link($term);
    $slides[] = ['sl' => $sl, 'term' => $term, 'url' => is_string($link) ? $link : '#', 'pool' => $pool];
}
if ($slides) :
    $bucket = (int) floor(time() / (3 * HOUR_IN_SECONDS));
    ?>
<div class="at-banner at-banner--dyn" data-bslides data-reveal>
    <?php foreach ($slides as $i => $s) :
        $pick = $s['pool'][($bucket + $i) % count($s['pool'])]; ?>
    <div class="at-bslide<?php echo $i === 0 ? ' is-on' : ''; ?>"<?php echo $i ? ' aria-hidden="true"' : ''; ?> data-pool="<?php echo esc_attr((string) wp_json_encode($s['pool'])); ?>" style="--img:url('<?php echo esc_url($pick['i']); ?>')">
        <div class="at-banner__copy">
            <?php echo $v->eyebrow($s['sl']['eyebrow'] !== '' ? $s['sl']['eyebrow'] : $s['term']->name); ?>
            <?php if ($s['sl']['title'] !== '') : ?><h2 class="at-title at-title--xl"><?php echo $v->rich($s['sl']['title']); ?></h2><?php endif; ?>
            <?php if ($s['sl']['text'] !== '') : ?><p class="at-lead"><?php echo nl2br(esc_html($s['sl']['text'])); ?></p><?php endif; ?>
            <a class="at-bslide__pick" href="<?php echo esc_url($pick['u']); ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><span class="at-bslide__name"><?php echo esc_html($pick['n']); ?></span><span class="at-bslide__price"><?php echo esc_html($pick['p']); ?></span></a>
            <?php if ($s['sl']['btn'] !== '') : ?><a class="at-btn at-btn--solid" href="<?php echo esc_url($s['url']); ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><span><?php echo esc_html($s['sl']['btn']); ?></span><?php echo $v->icon('arrow'); ?></a><?php endif; ?>
        </div>
        <div class="at-bslide__media" aria-hidden="true"><span class="at-bslide__bg"></span><span class="at-bslide__card"></span></div>
    </div>
    <?php endforeach; ?>
    <?php if (count($slides) > 1) : ?>
    <div class="at-bslide__dots"><?php foreach ($slides as $i => $s) : ?><button type="button" data-go="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr($s['term']->name); ?>"<?php echo $i === 0 ? ' aria-current="true"' : ''; ?>></button><?php endforeach; ?></div>
    <?php endif; ?>
</div>
<?php
    return;
endif;

if ($d['title'] === '' && !$d['image']) return;
$ends = 0;
if ($d['ends'] !== '') {
    $dt = date_create($d['ends'], wp_timezone());
    $ends = $dt ? $dt->getTimestamp() : 0;
}
?>
<div class="at-banner at-banner--<?php echo esc_attr($d['side']); ?>">
    <div class="at-banner__copy" data-reveal>
        <?php echo $v->eyebrow($d['eyebrow']); ?>
        <?php if ($d['title'] !== '') : ?><h2 class="at-title at-title--xl"><?php echo $v->rich($d['title']); ?></h2><?php endif; ?>
        <?php if ($d['text'] !== '') : ?><p class="at-lead"><?php echo nl2br(esc_html($d['text'])); ?></p><?php endif; ?>
        <?php if ($ends > time()) : ?>
        <div class="at-count" data-ends="<?php echo esc_attr((string) $ends); ?>" aria-label="অফার শেষ হতে বাকি">
            <span><b data-u="d">০০</b>দিন</span><span><b data-u="h">০০</b>ঘণ্টা</span><span><b data-u="m">০০</b>মিনিট</span><span><b data-u="s">০০</b>সেকেন্ড</span>
        </div>
        <?php endif; ?>
        <?php if ($d['btn'] !== '') : ?><a class="at-btn at-btn--solid" href="<?php echo $v->link($d['btn_url']); ?>"><span><?php echo esc_html($d['btn']); ?></span><?php echo $v->icon('arrow'); ?></a><?php endif; ?>
    </div>
    <?php if ($d['image']) : ?>
    <figure class="at-banner__media" data-reveal="mask"><?php echo $v->img($d['image'], 'full', ['class' => 'at-banner__img', 'sizes' => '(max-width: 860px) 100vw, 55vw', 'alt' => wp_strip_all_tags($d['title'])]); ?></figure>
    <?php endif; ?>
</div>
