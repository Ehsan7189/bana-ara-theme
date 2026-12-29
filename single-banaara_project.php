<?php get_header(); ?>

<main class="container section">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php the_post_thumbnail( 'large' ); ?>
		<ul>
			<?php
			$fields = array(
				'banaara_area'     => 'متراژ (مترمربع)',
				'banaara_location' => 'محل',
				'banaara_year'     => 'سال اجرا',
			);
			foreach ( $fields as $key => $label ) :
				$value = get_post_meta( get_the_ID(), $key, true );
				if ( $value ) : ?>
					<li><?php echo esc_html( $label . ': ' . $value ); ?></li>
				<?php endif;
			endforeach; ?>
		</ul>

		<?php the_content(); ?>
	<?php endwhile; ?>
	</main>

<?php get_footer(); ?>

