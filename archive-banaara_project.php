<?php get_header(); ?>

<main class="container section">
	<h1><?php post_type_archive_title(); ?></h1>
	<div class="grid">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="card">
				<?php the_post_thumbnail( 'medium_large' ); ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
	</div>
	<?php the_posts_pagination(); ?>
</main>

<?php get_footer(); ?>
