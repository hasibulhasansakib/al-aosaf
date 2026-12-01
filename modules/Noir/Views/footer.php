<?php
/** Native Noir footer. @var array $d data from NoirModule::data() */
if (!defined('ABSPATH')) exit;
$ico = [
    'fb' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12.07C22 6.51 17.52 2 12 2S2 6.51 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.52 1.49-3.91 3.78-3.91 1.1 0 2.25.2 2.25.2v2.47H15.2c-1.25 0-1.64.78-1.64 1.57v1.89h2.8l-.45 2.9h-2.35V22c4.78-.75 8.44-4.91 8.44-9.93z"/></svg>',
    'ig' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3zm11.5 1a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>',
    'wa' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.04 0C5.5 0 .18 5.32.18 11.86c0 2.09.55 4.14 1.6 5.95L0 24l6.36-1.67a11.84 11.84 0 005.68 1.45h.01c6.54 0 11.86-5.32 11.86-11.86 0-3.17-1.24-6.15-3.49-8.44zM12.05 21.7a9.8 9.8 0 01-4.99-1.37l-.36-.21-3.78.99 1.01-3.68-.23-.38a9.76 9.76 0 01-1.5-5.19c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.02 6.96 2.88a9.77 9.77 0 012.88 6.95c0 5.43-4.41 9.84-9.83 9.84zm5.39-7.36c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15s-.77.97-.94 1.17c-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37s-1.04 1.02-1.04 2.49 1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.48.71.31 1.26.49 1.69.62.71.22 1.35.19 1.86.12.57-.08 1.76-.72 2.01-1.42.25-.69.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35z"/></svg>',
];
?>
<footer class="aa-nf" aria-label="Footer">
    <div class="aa-nf__wrap">
        <section class="aa-nf__card aa-nf__brand" aria-label="<?php echo esc_attr($d['name']); ?>">
            <a class="aa-nf__logo" href="<?php echo esc_url(home_url('/')); ?>">
                <?php if ($d['logo']) : ?><img src="<?php echo esc_url($d['logo']); ?>" alt="<?php echo esc_attr($d['name']); ?>" width="140" height="44" loading="lazy" decoding="async"><?php else : ?><span><?php echo esc_html($d['name']); ?></span><?php endif; ?>
            </a>
            <?php if ($d['tagline']) : ?><p class="aa-nf__tag"><?php echo esc_html($d['tagline']); ?></p><?php endif; ?>
            <p class="aa-nf__desc">খাঁটি মানের পাঞ্জাবি, ঘড়ি আর মেনস ফ্যাশন, ১০০% অরিজিনাল। সারা বাংলাদেশে ক্যাশ অন ডেলিভারি, হাতে পেয়ে চেক করে টাকা দিন।</p>
            <div class="aa-nf__social">
                <a href="<?php echo esc_url($d['fb']); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo $ico['fb']; ?></a>
                <a href="<?php echo esc_url($d['ig']); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo $ico['ig']; ?></a>
                <a href="<?php echo esc_url($d['wa']); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo $ico['wa']; ?></a>
            </div>
        </section>

        <section class="aa-nf__card" aria-label="যোগাযোগ">
            <h2 class="aa-nf__title">যোগাযোগ</h2>
            <ul class="aa-nf__list">
                <?php if ($d['address']) : ?><li><span class="aa-nf__badge">ঠিকানা</span><span><?php echo esc_html($d['address']); ?></span></li><?php endif; ?>
                <?php if ($d['hours']) : ?><li><span class="aa-nf__badge">সময়</span><span><?php echo esc_html($d['hours']); ?></span></li><?php endif; ?>
                <?php if ($d['email']) : ?><li><span class="aa-nf__badge">ইমেইল</span><a href="mailto:<?php echo esc_attr($d['email']); ?>"><?php echo esc_html($d['email']); ?></a></li><?php endif; ?>
            </ul>
            <a class="aa-nf__hot" href="tel:<?php echo esc_attr($d['phone']); ?>">
                <span class="aa-nf__hot-l">হটলাইন</span>
                <span class="aa-nf__hot-n"><?php echo esc_html($d['phone']); ?></span>
            </a>
        </section>

        <?php if ($d['policy']) : ?>
        <nav class="aa-nf__card" aria-label="পলিসি">
            <h2 class="aa-nf__title">পলিসি</h2>
            <ul class="aa-nf__links">
                <?php foreach ($d['policy'] as [$u, $t]) : ?><li><a href="<?php echo esc_url($u); ?>"><?php echo esc_html($t); ?></a></li><?php endforeach; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php if ($d['shop']) : ?>
        <nav class="aa-nf__card" aria-label="শপ">
            <h2 class="aa-nf__title">আমাদের শপ</h2>
            <ul class="aa-nf__links">
                <?php foreach ($d['shop'] as [$u, $t]) : ?><li><a href="<?php echo esc_url($u); ?>"><?php echo esc_html($t); ?></a></li><?php endforeach; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
    <div class="aa-nf__bar">
        <p>© <?php echo esc_html(wp_date('Y') . ' ' . $d['name']); ?>. সর্বস্বত্ব সংরক্ষিত।</p>
        <p class="aa-nf__cod">সারা দেশে ক্যাশ অন ডেলিভারি</p>
    </div>
</footer>
