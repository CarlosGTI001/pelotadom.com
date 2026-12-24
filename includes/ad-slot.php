<?php
declare(strict_types=1);
/**
 * Componente de bloque publicitario optimizado para Core Web Vitals (sin CLS).
 * Variables esperadas: $config, $slotKey, $slotId, $format ('horizontal' | 'rectangle' | 'in-article')
 */
if (empty($config['ads']['enabled'])) {
    return;
}

$clientId         = $config['ads']['adsense_client'] ?? '';
$showPlaceholders = !empty($config['ads']['show_placeholders']);

if ($clientId === '' && !$showPlaceholders) {
    return;
}

$formatClass = 'ad-slot--' . preg_replace('/[^a-z0-9_-]/i', '', $format);
?>
<aside class="ad-slot <?= e($formatClass) ?>" aria-label="Publicidad">
    <span class="ad-slot__label">Publicidad</span>
    <?php if ($clientId !== '' && $slotId !== ''): ?>
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="<?= e($clientId) ?>"
             data-ad-slot="<?= e($slotId) ?>"
             data-ad-format="<?= $format === 'in-article' ? 'fluid' : 'auto' ?>"
             data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    <?php elseif ($showPlaceholders): ?>
        <div class="ad-slot__placeholder">
            Espacio AdSense reservado (<code><?= e($slotKey) ?></code> · <?= e($format) ?>)
        </div>
    <?php endif; ?>
</aside>
