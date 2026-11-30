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
<style id="tg4u-holiday-card">
#christmas {
    --pine: #13433f;
    --cranberry: #941d3b;
    --paper: #fff6e6;
    color: var(--pine);
    padding: 16px clamp(12px, 5vw, 64px) 20px;
    background-color: #184943;
    background-image: repeating-linear-gradient(90deg, transparent 0 27px, #e5959b29 27px 30px, transparent 30px 34px), repeating-linear-gradient(0deg, transparent 0 27px, #e5959b29 27px 30px, transparent 30px 34px);
    scroll-margin-top: 5rem;
}
#christmas .holiday-frame {
    max-width: 940px; margin: auto; padding: 6px;
    background: repeating-linear-gradient(135deg, #a12743 0 9px, #fff5de 9px 17px, #ecb3b2 17px 20px, #fff5de 20px 24px);
    border: 1px solid #2c2028; box-shadow: 3px 4px #082d2b;
}
#christmas .holiday-inside { background: var(--paper); border: 1px solid var(--pine); }
#christmas .holiday-bar {
    display: flex; justify-content: space-between; align-items: center; gap: 8px;
    padding: 5px 12px; color: #fff7dc; background: var(--pine);
    font: bold 11px/1.3 'Courier New', monospace; letter-spacing: .045em;
}
#christmas .holiday-card {
    display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 14px;
    padding: 14px clamp(12px, 4vw, 45px);
    background-image: radial-gradient(ellipse at 90% 75%, #f8d0c6 0, transparent 51%);
}
#christmas h2 { margin: 0; color: var(--cranberry); }
#christmas .holiday-script { display: block; font: bold italic clamp(36px, 6vw, 67px)/.98 Georgia, serif; letter-spacing: -.065em; text-shadow: 1px 2px #f6c3bd; }
#christmas .holiday-caps { display: block; margin: 5px 0 11px 3px; font: bold 11px/1.2 Verdana, sans-serif; letter-spacing: .27em; text-transform: uppercase; }
#christmas .holiday-away { margin: 0; color: #58353e; font: italic 14px/1.45 Georgia, serif; max-width: 41ch; }
#christmas .holiday-shop { display: inline-flex; align-items: center; min-height: 44px; color: var(--cranberry); font-weight: bold; text-decoration: underline; }
#christmas .holiday-souvenir { display: grid; justify-items: center; gap: 4px; }
#christmas .holiday-globe { display: block; position: relative; width: 116px; height: 132px; }
#christmas .holiday-glass {
    position: absolute; overflow: hidden; inset: 0 1px 18px; border-radius: 50%; border: 2px solid #275454;
    background: radial-gradient(ellipse at 23% 22%, #fff9 0 4%, transparent 5%), radial-gradient(ellipse at 70% 18%, #ffffed 0 2%, transparent 3%), linear-gradient(#83b9bd, #c5e2dc 65%, #fff9ec 66%);
    box-shadow: inset 2px 1px 0 white, inset -4px -3px 0 #567f7d70;
}
#christmas .holiday-fir {
    position: absolute; left: 6%; bottom: 20%; width: 32%; height: 47%; background: linear-gradient(100deg,#2e7266 52%,#174c48 53%);
    clip-path: polygon(45% 0,56% 0,56% 12%,65% 12%,65% 23%,75% 23%,75% 33%,66% 33%,66% 42%,78% 42%,78% 52%,89% 52%,89% 63%,73% 63%,73% 72%,87% 72%,87% 82%,100% 82%,100% 92%,57% 92%,57% 100%,43% 100%,43% 92%,0 92%,0 82%,13% 82%,13% 72%,27% 72%,27% 63%,11% 63%,11% 52%,22% 52%,22% 42%,34% 42%,34% 33%,25% 33%,25% 23%,35% 23%,35% 12%,45% 12%);
}
#christmas .holiday-fir.far { left: 68%; bottom: 24%; height: 34%; width: 23%; }
#christmas .holiday-house {
    position: absolute; bottom: 17%; left: 33%; width: 40%; height: 30%; background: #bc754d; border: 2px solid #78432f;
    box-shadow: inset 3px 0 #f5bd8b, inset -3px 0 #945136, 0 3px #98b4a6;
}
#christmas .holiday-house::before {
    content: ''; position: absolute; left: -17%; top: -59%; width: 134%; height: 75%; background: linear-gradient(#fff9ed 0 22%, #b35345 22% 54%, #fff9ed 54% 73%, #9b4339 73%);
    clip-path: polygon(45% 0,60% 0,60% 15%,70% 15%,70% 30%,80% 30%,80% 48%,90% 48%,90% 66%,100% 66%,100% 100%,0 100%,0 66%,10% 66%,10% 48%,20% 48%,20% 30%,32% 30%,32% 15%,45% 15%);
}
#christmas .holiday-house::after {
    content: ''; position: absolute; inset: 28% 13% 37% 55%; background: linear-gradient(90deg, transparent 42%, #834634 43% 57%, transparent 58%), linear-gradient(transparent 42%, #834634 43% 57%, transparent 58%), #ffdf8e;
    border: 1px solid #874531; box-shadow: -13px 8px 0 1px #7a3b33;
}
#christmas .holiday-flakes {
    position: absolute; inset: -40% 0 0; pointer-events: none;
    background-image: radial-gradient(circle,#fff 0 1px,transparent 1.6px),radial-gradient(circle,#fffcde 0 1.5px,transparent 2px);
    background-size: 17px 23px, 29px 31px; background-position: 3px 4px, 13px 11px;
}
#christmas .holiday-base { position: absolute; width: 70%; height: 18%; bottom: 2%; left: 15%; background: linear-gradient(#b94b64 0 16%,#80233e 16% 40%,#a23850 40% 74%,#6d2238 74%); border: 2px solid #562b39; border-radius: 5px 5px 9px 9px; color: #fff0c8; text-align: center; font: bold 13px/1.3 Georgia,serif; letter-spacing: .12em; }
#christmas .holiday-shake { min-height: 32px; padding: 4px 10px; border: 2px outset #f6d5c7; background: #f7dbce; color: #61273a; font: bold 11px Verdana,sans-serif; cursor: pointer; }
#christmas .holiday-shake:active { border-style: inset; }
#christmas :focus-visible { outline: 3px solid var(--pine); outline-offset: 3px; }
#christmas .holiday-items { list-style:none; margin:0; padding:12px; border-top:1px dashed #bf9395; display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr)); gap:12px; }
#christmas .holiday-item { display:flex; align-items:center; gap:10px; color:var(--pine); }
#christmas .holiday-item img { width:64px; height:76px; object-fit:contain; background:#fff; }
@media (max-width:500px) {
    #christmas .holiday-card { gap:6px; padding:14px 10px; }
    #christmas .holiday-globe { width:80px; height:92px; }
    #christmas .holiday-base { font-size:10px; }
    #christmas .holiday-shake { min-height:44px; padding:3px 7px; }
    #christmas .holiday-away { font-size:13px; }
}
</style>
<section id="christmas" aria-labelledby="christmas-title">
    <div class="holiday-frame"><div class="holiday-inside">
        <div class="holiday-bar"><span>♥ &nbsp; xmas_card.gif</span><?php if ( empty( $christmas_products ) ) : ?><span>Coming soon</span><?php endif; ?></div>
        <div class="holiday-card">
            <div>
                <h2 id="christmas-title"><span class="holiday-script">Christmas</span> <span class="holiday-caps">Collection</span></h2>
                <?php if ( $christmas_products ) : ?>
                    <a class="holiday-shop" href="<?php echo esc_url( get_term_link( 'christmas', 'product_cat' ) ); ?>">Shop the Christmas collection ↗</a>
                <?php else : ?>
                    <p class="holiday-away">Away message: “my gingerbread house has a guy upstairs.”</p>
                <?php endif; ?>
            </div>
            <div class="holiday-souvenir">
                <span class="holiday-globe" role="img" aria-label="A tiny gingerbread house in a Christmas snow globe">
                    <span class="holiday-glass"><span class="holiday-fir"></span><span class="holiday-fir far"></span><span class="holiday-house"></span><span class="holiday-flakes"></span></span>
                    <span class="holiday-base" aria-hidden="true">✦ ♥ ✦</span>
                </span>
                <button type="button" class="holiday-shake" hidden>Shake globe</button>
            </div>
        </div>
        <?php if ( $christmas_products ) : ?>
            <ul class="holiday-items">
                <?php foreach ( $christmas_products as $item ) : ?>
                    <li><a class="holiday-item" href="<?php echo esc_url( $item->get_permalink() ); ?>">
                        <?php echo wp_kses_post( $item->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ) ); ?>
                        <span><strong><?php echo esc_html( $item->get_name() ); ?></strong><br><?php echo wp_kses_post( $item->get_price_html() ); ?></span>
                    </a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div></div>
</section>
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
