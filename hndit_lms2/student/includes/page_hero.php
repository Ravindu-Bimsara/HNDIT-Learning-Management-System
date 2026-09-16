<?php
/**
 * Reusable page hero banner
 * Expects: $heroTitle, $heroSubtitle, $heroIcon, $heroVariant (blue|green|purple|amber|cyan)
 */
$heroVariant = $heroVariant ?? 'blue';
$heroLabel   = $heroLabel ?? 'Student Portal';
?>
<div class="portal-page-hero portal-page-hero--<?php echo htmlspecialchars($heroVariant); ?> reveal">
    <div class="portal-page-hero__orb portal-page-hero__orb--1"></div>
    <div class="portal-page-hero__orb portal-page-hero__orb--2"></div>
    <div class="portal-page-hero__inner">
        <span class="portal-page-hero__label"><?php echo htmlspecialchars($heroLabel); ?></span>
        <h1>
            <span class="portal-page-hero__icon"><i class="fas <?php echo htmlspecialchars($heroIcon); ?>"></i></span>
            <?php echo htmlspecialchars($heroTitle); ?>
        </h1>
        <p><?php echo htmlspecialchars($heroSubtitle); ?></p>
    </div>
</div>
