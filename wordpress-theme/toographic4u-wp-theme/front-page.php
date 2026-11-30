<?php get_header(); ?>
<main id="main">
	<section class="hero">
		<div class="hero-copy">
			<p class="eyebrow"><span class="eyebrow-star">✦</span> PERSONAL WEBSITE ENERGY</p>
			<h1>Nobody<br>was happy<br>in <em>2004.</em></h1>
			<p class="hero-description">Funny T-shirts and cute graphic tees for a generation that processed nothing and posted everything.</p>
			<a class="button button-dark" href="#shop">Enter at your own risk <span aria-hidden="true">»</span></a>
			<p class="hero-note">Funny T-shirts • cute baby tees • unresolved feelings</p>
		</div>
		<div class="hero-art" aria-label="A nostalgic chat window beside a graphic tee illustration" role="img">
			<div class="chat-window"><div class="chat-title"><span>Instant Messenger — Too Graphic 4U</span><span class="window-controls">_ □ ×</span></div><div class="chat-content"><span class="chat-label">AWAY MESSAGE</span><strong>nobody was<br>happy in 2004</strong><span class="online-status"><i></i> away. obviously.</span></div></div>
			<div class="tee-shape"><span>whatever<br>...</span></div><div class="burst burst-one">offline</div><div class="burst burst-two">4U</div><span class="spark spark-one">✳</span><span class="spark spark-two">✦</span><div class="hero-sticker" aria-hidden="true">UNDER<br>CONSTRUCTION</div>
		</div>
	</section>
	<div class="ticker" aria-label="Funny graphic tees, baby tees, hoodies and crewnecks"><div class="ticker-track"><span>NO ONE WAS OKAY IN 2004</span><b>✳</b><span>FUNNY GRAPHIC TEES</span><b>✳</b><span>CUTE BABY TEES</span><b>✳</b><span>NO ONE WAS OKAY IN 2004</span><b>✳</b><span>FUNNY GRAPHIC TEES</span><b>✳</b><span>CUTE BABY TEES</span><b>✳</b></div></div>
	<?php
$christmas_products = function_exists( 'wc_get_products' )
    ? wc_get_products( array( 'category' => array( 'christmas' ), 'status' => 'publish', 'limit' => -1, 'orderby' => 'date', 'order' => 'DESC' ) )
    : array();
$christmas_products = array_slice( array_filter( $christmas_products, static function ( $item ) { return $item->is_visible(); } ), 0, 3 );
?>
<section id="christmas" aria-labelledby="christmas-title" style="padding:clamp(18px,3vw,32px) clamp(20px,7vw,82px);background:#381728;color:#fff2f6;border-bottom:3px double #eabccc;scroll-margin-top:5rem">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px 24px">
        <h2 id="christmas-title" style="margin:0;font-size:clamp(23px,4vw,36px);letter-spacing:-.045em;line-height:1.12"><span aria-hidden="true" style="color:#ffacca">✳</span> Christmas Collection</h2>
        <?php if ( empty( $christmas_products ) ) : ?>
            <p style="margin:0;color:#ffc8dd;font-family:var(--pixel,monospace);font-size:12px">Coming soon</p>
        <?php else : ?>
            <a style="padding:10px 0;color:#ffc8dd;text-decoration:underline" href="<?php echo esc_url( get_term_link( 'christmas', 'product_cat' ) ); ?>">Shop the Christmas collection <span aria-hidden="true">↗</span></a>
        <?php endif; ?>
    </div>
    <?php if ( $christmas_products ) : ?>
        <ul style="list-style:none;padding:0;margin:16px 0 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:12px">
            <?php foreach ( $christmas_products as $item ) : ?>
                <li><a style="display:flex;align-items:center;gap:12px;color:inherit" href="<?php echo esc_url( $item->get_permalink() ); ?>">
                    <?php echo wp_kses_post( $item->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy', 'style' => 'width:64px;height:76px;object-fit:contain;background:#fff' ) ) ); ?>
                    <span><strong><?php echo esc_html( $item->get_name() ); ?></strong><br><?php echo wp_kses_post( $item->get_price_html() ); ?></span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p style="margin:8px 0 0;font:italic 14px/1.5 Verdana,sans-serif">Away message: “my gingerbread house has a guy upstairs.”</p>
    <?php endif; ?>
</section>
	<section class="shop-section section-wrap" id="shop">
		<div class="section-heading"><div><p class="eyebrow">welcome to the shop</p><h2>Same <em>problems.</em></h2></div><p>Funny graphic tees, baby tees, hoodies, and crewnecks for nostalgia with a bad attitude.</p></div>
		<div class="mood-tabs" role="group" aria-label="Filter products by category"><button class="mood-tab is-active" data-filter="all" aria-pressed="true">Everything</button><button class="mood-tab" data-filter="tee" aria-pressed="false">Funny T-shirts</button><button class="mood-tab" data-filter="baby-tee" aria-pressed="false">Baby tees</button><button class="mood-tab" data-filter="hoodie" aria-pressed="false">Hoodies</button><button class="mood-tab" data-filter="crewneck" aria-pressed="false">Crewnecks</button></div>
		<div id="product-grid" class="product-grid" aria-live="polite">
			<?php
			$products = array();
			if ( function_exists( 'wc_get_products' ) ) :
				$products = wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'orderby' => 'date', 'order' => 'DESC' ) );
				foreach ( $products as $product ) :
					$product_id = $product->get_id();
					$filter_key = tg4u_product_filter_key( $product_id );
					?>
					<article class="product-card" data-category="<?php echo esc_attr( $filter_key ); ?>">
						<a class="product-image" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" aria-label="View <?php echo esc_attr( $product->get_name() ); ?>"><?php echo wp_kses_post( $product->get_image( 'full', array( 'loading' => 'lazy', 'decoding' => 'async' ) ) ); ?><?php if ( $product->is_on_sale() ) : ?><span class="product-tag">on sale</span><?php endif; ?></a>
						<div class="product-meta"><div><p><?php echo esc_html( $product->get_name() ); ?></p><p class="product-type"><?php echo esc_html( wc_get_product_category_list( $product_id, ', ', '', '' ) ? wp_strip_all_tags( wc_get_product_category_list( $product_id, ', ', '', '' ) ) : 'Graphic tee' ); ?></p></div><span><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
						<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?><a class="product-buy" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" rel="nofollow">Add to bag +</a><?php else : ?><a class="product-buy" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">View details ↗</a><?php endif; ?>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
		<?php if ( empty( $products ) ) : ?><div id="empty-store" class="empty-store"><span class="empty-doodle" aria-hidden="true">♡</span><p class="eyebrow">under construction</p><h3>Nothing to see here yet.</h3><p>Your first funny T-shirts and cute graphic tees are being created now. Check back when the drop is ready.</p></div><?php endif; ?>
	</section>
	<section class="quote-band" id="about"><div class="quote-doodle" aria-hidden="true">✦</div><p class="eyebrow">Too Graphic 4U • myspace coded</p><h2>Your MySpace<br>top 8 could not save you.</h2><p>Funny graphic tees for the girl who remembers the screen name, the sad song in the profile, and the top 8 drama.</p><a href="#shop" class="text-link">Look at the clothes, avoid your feelings <span aria-hidden="true">↗</span></a></section>
	<section class="about-seo section-wrap"><div class="about-seo-heading"><p class="eyebrow">The long story, short</p><h2>Terminally<br><em>online.</em></h2></div><div class="about-seo-copy"><p>Too Graphic 4U makes funny T-shirts and cute graphic tees with Y2K nostalgia and millennial internet humor. The collection includes graphic tees, fitted baby tees, hoodies, and crewneck sweatshirts, with the deadpan mood of a 2004 away message.</p><p>Looking for funny cute T-shirts or a graphic tee with a throwback feel? Browse the shop for designs with vintage internet energy, punk attitude, and a sense of humor that has not been resolved in therapy.</p><a class="text-link" href="#shop">Browse funny graphic tees <span aria-hidden="true">↗</span></a></div></section>
	<section class="faq-section section-wrap" id="faq"><div><p class="eyebrow">Quick answers</p><h2>Good <em>questions.</em></h2></div><div class="faq-list"><details><summary>What is Too Graphic 4U?</summary><p>Too Graphic 4U is an online clothing shop focused on funny T-shirts, cute graphic tees, baby tees, hoodies, and crewnecks.</p></details><details><summary>What kinds of clothes are available?</summary><p>The shop features funny graphic T-shirts, fitted baby tees, hoodies, and crewneck sweatshirts. Each product page includes its current sizes, colors, price, and details.</p></details><details><summary>How do I place an order?</summary><p>Choose a product, select the available options, and add it to your bag. Checkout securely through the store.</p></details><details><summary>How do I find shipping and return details?</summary><p>Shipping and return information will be shown at checkout and on the store’s policy pages as soon as those details are finalized.</p></details></div></section>
</main>
<?php get_footer(); ?>
