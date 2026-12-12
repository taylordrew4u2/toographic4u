<?php
defined( 'ABSPATH' ) || exit;
get_header();
$items = tg4u_available_cards( array() );
$holiday = tg4u_available_cards( array( 'category' => array( 'christmas' ), 'limit' => 8 ) );
$season = in_array( wp_date( 'n' ), array( '11', '12' ), true );
// The supplier's Christmas category also contains evergreen prints.
$today = wp_date( 'Y-m-d' );
$campaign_hero = array();
if ( '2026-12-09' <= $today && $today <= '2026-12-24' ) {
	$campaign_hero = tg4u_available_cards( array( 'include' => array( 443 ), 'category' => array( 'christmas' ), 'limit' => 1 ) );
}
$christmas_url = null;
$christmas_picks = array();
$featured_family_ids = array();
if ( '2026-12-10' <= $today && $today <= '2026-12-24' ) {
    $term = get_term_by( 'slug', 'christmas', 'product_cat' );
    $archive = $term ? get_term_link( $term ) : null;
    if ( $archive && ! is_wp_error( $archive ) ) {
        // Each group is one print family, ordered by the featured buyable cut.
        $families = array( array( 459 ), array( 493, 358, 406, 432 ), array( 451, 374 ), array( 468, 399, 425 ), array( 443, 391, 485 ), array( 477, 410, 440 ) );
        $available = tg4u_available_cards( array( 'category' => array( 'christmas' ), 'limit' => -1 ) );
        $by_id = array();
        foreach ( $available as $product ) { $by_id[ $product->get_id() ] = $product; }
        foreach ( $families as $family ) {
            foreach ( $family as $id ) {
                if ( isset( $by_id[ $id ] ) ) {
                    $christmas_picks[] = $by_id[ $id ];
                    $featured_family_ids = array_merge( $featured_family_ids, $family );
                    break;
                }
            }
        }
        if ( $christmas_picks ) { $christmas_url = $archive; }
    }
}
$feature = $campaign_hero[0] ?? ( $items[0] ?? null );
// Each holiday print has one front-page placement. All cuts remain in the shop archives.
$feature_id = $feature ? $feature->get_id() : 0;
if ( $feature_id ) {
    $christmas_picks = array_filter( $christmas_picks, static function ( $product ) use ( $feature_id ) {
        return $feature_id !== $product->get_id();
    } );
}
$omit_from_grid = $featured_family_ids;
$omit_from_grid[] = $feature_id;
if ( $season && ! $christmas_url ) {
    $holiday = array_filter( $holiday, static function ( $product ) use ( $feature_id ) {
        return $feature_id !== $product->get_id();
    } );
    foreach ( $holiday as $gift ) { $omit_from_grid[] = $gift->get_id(); }
}
$available_ids = array_map( static function ( $product ) { return $product->get_id(); }, $items );
foreach ( tg4u_equivalent_listings() as $group ) {
    $available_group = array_values( array_intersect( $group, $available_ids ) );
    $omit_from_grid = array_merge( $omit_from_grid, array_slice( $available_group, 1 ) );
}
$items = array_filter( $items, static function ( $product ) use ( $omit_from_grid ) {
    return ! in_array( $product->get_id(), $omit_from_grid, true );
} );
$shop_url = wc_get_page_permalink( 'shop' );
?>
<main id="main" class="tg-store">
<section class="tg-hero" aria-labelledby="tg-heading">
<div class="tg-intro">
<p class="tg-handle">xXtooGraphic4UXx <span>is away</span></p>
<?php if ( $christmas_url ) : ?>
<h1 id="tg-heading">My mom printed the <em>Christmas chat.</em></h1>
<p class="tg-deck">Christmas graphic tees, baby tees and drop-shoulder cuts.</p>
<div class="tg-campaign-actions"><a class="tg-action" href="<?php echo esc_url( $christmas_url ); ?>">Shop Christmas <span aria-hidden="true">→</span></a>
<a class="tg-all" href="<?php echo esc_url( $shop_url ); ?>">Shop all merch</a></div>
<?php else : ?>
<h1 id="tg-heading">Nobody was happy in <em>2004.</em></h1>
<p class="tg-deck">Funny graphic tees for everyone who said it in an away message first.</p>
<a class="tg-action" href="#shop">Shop the collection <span aria-hidden="true">↓</span></a>
<?php endif; ?>
</div>
<?php if ( $feature ) : ?>
<a class="tg-window" href="<?php echo esc_url( $feature->get_permalink() ); ?>">
<span class="tg-bar"><?php echo $campaign_hero ? 'holiday attachment' : 'new attachment'; ?> <span aria-hidden="true">✦</span></span>
<?php echo wp_kses_post( $feature->get_image( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width:680px) 90vw, 450px', 'alt' => '' ) ) ); ?>
<span class="tg-feature-title"><?php echo esc_html( $feature->get_name() ); ?></span>
<span class="tg-feature-buy"><?php echo wp_kses_post( $feature->get_price_html() ); ?> · <?php echo $feature->is_type( 'variable' ) ? 'Choose size' : 'View item'; ?> →</span>
</a>
<?php endif; ?>
</section>
<?php if ( $season ) : ?>
<section id="christmas" class="tg-holiday"><div class="holiday-souvenir">
                <span class="holiday-globe" role="img" aria-label="A tiny gingerbread house in a Christmas snow globe">
                    <span class="holiday-glass"><span class="holiday-fir"></span><span class="holiday-fir far"></span><span class="holiday-house"></span><span class="holiday-flakes"></span></span>
                    <span class="holiday-base" aria-hidden="true">✦ ♥ ✦</span>
                </span>
                <button type="button" class="holiday-shake" hidden>Shake globe</button></div><h2>Christmas collection</h2>
<?php if ( $christmas_url ) : ?>
<p class="tg-print-note">AI-assisted styling. See each tee for original product photos and sizes.</p>
<div class="tg-print-picks">
<?php foreach ( $christmas_picks as $gift ) : ?>
<a class="tg-print-card" href="<?php echo esc_url( $gift->get_permalink() ); ?>">
<?php echo wp_kses_post( $gift->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => '', 'sizes' => '(max-width:680px) 45vw, 260px' ) ) ); ?>
<span class="tg-print-name"><?php echo esc_html( $gift->get_name() ); ?></span>
<span class="tg-print-price"><?php echo wp_kses_post( $gift->get_price_html() ); ?> · Choose size →</span></a>
<?php endforeach; ?></div>
<a class="tg-all" href="<?php echo esc_url( $christmas_url ); ?>">See the full Christmas collection →</a>
<?php elseif ( $holiday ) : foreach ( $holiday as $gift ) : ?>
<a href="<?php echo esc_url( $gift->get_permalink() ); ?>">Shop <?php echo esc_html( $gift->get_name() ); ?> · <?php echo wp_kses_post( $gift->get_price_html() ); ?> →</a>
<?php endforeach; else : ?><p>Holiday away message up soon. <a href="#shop">Shop the current collection</a></p><?php endif; ?></section>
<script>
(() => {
    const card = document.getElementById('christmas');
    const flakes = card.querySelector('.holiday-flakes');
    const globe = card.querySelector('.holiday-globe');
    const button = card.querySelector('.holiday-shake');
    if (!globe.animate) return;
    button.hidden = false;
    button.addEventListener('click', () => {
        [globe, flakes].forEach(part => part.getAnimations().forEach(animation => animation.cancel()));
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            flakes.style.backgroundPosition = flakes.style.backgroundPosition === '8px 10px' ? '3px 4px' : '8px 10px';
            return;
        }
        globe.animate([{transform:'rotate(0)'},{transform:'rotate(-9deg)'},{transform:'rotate(7deg)'},{transform:'rotate(-3deg)'},{transform:'rotate(0)'}], {duration:430});
        flakes.animate([{transform:'translateY(0)'},{transform:'translateY(26%)'}], {duration:1300, iterations:2, easing:'ease-out'});
    });
})();
</script>
<?php endif; ?>
<section class="section-wrap" id="shop">
<h2>Shop by fit</h2>
<div class="mood-tabs" role="group" aria-label="Filter clothes">
<?php foreach ( array( 'all' => 'Everything', 'tee' => 'Graphic tees', 'baby-tee' => 'Baby tees', 'hoodie' => 'Hoodies', 'crewneck' => 'Sweatshirts' ) as $key => $label ) : ?>
<button type="button" class="mood-tab<?php echo 'all' === $key ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo 'all' === $key ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?></div>
<div class="product-grid">
<?php foreach ( $items as $product ) : $key = tg4u_product_filter_key( $product->get_id() ); ?>
<article class="product-card" data-category="<?php echo esc_attr( $key ); ?>">
<a class="product-image" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>"><?php echo wp_kses_post( $product->get_image( 'full', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width:680px) 44vw, 360px' ) ) ); ?></a>
<div class="product-meta"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a><span><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
<a class="product-buy" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo $product->is_type( 'variable' ) ? 'Choose size' : 'View item'; ?> →</a>
</article>
<?php endforeach; ?></div>
<a class="tg-all" href="<?php echo esc_url( $shop_url ); ?>">Browse the full shop →</a>
</section>
<section class="tg-notes" id="about"><h2>Your MySpace top 8 could not save you.</h2><p>Graphic tees, fitted baby tees and sweatshirts for people who remember exactly who moved them to number nine.</p></section>
<section class="tg-notes" id="faq"><h2>Before you order</h2><details><summary>Which size should I choose?</summary><p>Open the item to see its measurements and available sizes. Compare the measurements with a shirt you like, then select your size and add it to your bag.</p></details><nav class="tg-help" aria-label="Shopping help"><?php tg4u_shopfront_policy_links(); ?></nav></section>
</main>
<?php get_footer(); ?>
