<?php get_header(); ?>

<main>
	<?php while ( have_posts() ) : the_post(); ?>
		<h2><?php the_title(); ?></h2>
		<?php the_excerpt(); ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>