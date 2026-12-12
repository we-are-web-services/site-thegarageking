<?php
/**
 * Title: Packages and pricing teaser
 * Slug: garage-king/packages
 * Categories: garage-king
 */
// From the client's comments in the Website Content Outline (current combination packages; the client will tweak them later).
$pk = array(
	array( 'The Emerson', 'Buy two racks, get one case of slatwall free.', '$2,960' ),
	array( 'The Duke', 'Buy four cases of slatwall or four racks, get two cases of slatwall or two racks free.', '$5,920' ),
	array( 'The Earl', 'Contents and price are confirmed when you book your free design consultation.', 'Ask Us' ),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"ink","textColor":"white","className":"gk-section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group alignfull gk-section has-white-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"gk-eyebrow","textColor":"amber"} -->
<p class="gk-eyebrow has-amber-color has-text-color">Pricing</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textColor":"white"} -->
<h2 class="wp-block-heading has-white-color has-text-color">Packages and Pricing</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Three popular combinations, and our regular pricing, so you know what to expect before you book.</p>
<!-- /wp:paragraph -->
<!-- wp:columns {"className":"gk-cards","style":{"spacing":{"blockGap":{"top":"1.25rem","left":"1.25rem"}}}} -->
<div class="wp-block-columns gk-cards">
<?php foreach ( $pk as $i => $c ) : ?>
<!-- wp:column {"className":"gk-card"} -->
<div class="wp-block-column gk-card"><!-- wp:heading {"level":3,"textColor":"amber"} -->
<h3 class="wp-block-heading has-amber-color has-text-color"><?php echo esc_html( $c[0] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $c[1] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"white","fontSize":"small"} -->
<p class="has-white-color has-text-color has-small-font-size"><strong><?php echo esc_html( $c[2] ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/garage-storage-pricing">See Regular Pricing</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
