<?php get_header(); ?>
<main id="main" class="page-shell">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>><h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1><div class="entry-content"><?php the_excerpt(); ?></div></article>
	<?php endwhile; else : ?><h1>Nothing here yet.</h1><?php endif; ?>
</main>
<?php get_footer(); ?>
