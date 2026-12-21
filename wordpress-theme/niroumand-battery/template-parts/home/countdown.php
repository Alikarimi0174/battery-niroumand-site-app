<?php
/**
 * CountdownTimer — server-rendered initial values + real deadline for client-side ticking.
 *
 * Args: deadline (int unix), remaining (int seconds), now (int unix), expired (bool)
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$deadline  = isset($args['deadline']) ? (int) $args['deadline'] : niroumand_get_offers_deadline();
$now       = isset($args['now']) ? (int) $args['now'] : time();
$remaining = isset($args['remaining']) ? (int) $args['remaining'] : max(0, $deadline - $now);
$expired   = isset($args['expired']) ? (bool) $args['expired'] : ($remaining <= 0);

$units = array(
    'days'    => array('label' => 'روز', 'value' => intdiv($remaining, DAY_IN_SECONDS)),
    'hours'   => array('label' => 'ساعت', 'value' => intdiv($remaining % DAY_IN_SECONDS, HOUR_IN_SECONDS)),
    'minutes' => array('label' => 'دقیقه', 'value' => intdiv($remaining % HOUR_IN_SECONDS, MINUTE_IN_SECONDS)),
    'seconds' => array('label' => 'ثانیه', 'value' => $remaining % MINUTE_IN_SECONDS),
);
?>
<div class="isp-countdown-wrap"
     data-countdown
     data-deadline="<?php echo esc_attr($deadline); ?>"
     data-remaining="<?php echo esc_attr($remaining); ?>"
     data-server-now="<?php echo esc_attr($now); ?>">
    <div class="isp-countdown" role="timer" aria-label="زمان باقی‌مانده تا پایان کمپین"<?php echo $expired ? ' hidden' : ''; ?>>
        <?php foreach ($units as $key => $unit) : ?>
            <div class="isp-cd-cell">
                <span class="isp-cd-num" data-cd="<?php echo esc_attr($key); ?>"><?php echo esc_html(niroumand_fa_digits(str_pad((string) $unit['value'], 2, '0', STR_PAD_LEFT))); ?></span>
                <span class="isp-cd-label"><?php echo esc_html($unit['label']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="isp-amazing-ended" data-cd-ended<?php echo $expired ? '' : ' hidden'; ?>>
        این کمپین به پایان رسیده است؛ به‌زودی پیشنهادهای جدید را اعلام می‌کنیم.
    </p>
</div>
