<?php get_header(); ?>

<section class="hero">
	<div class="container">
		<h1>می‌سازیم تا بماند</h1>
		<p>طراحی، ساخت و بازسازی ساختمان با تیم بناآرا</p>
		<a class="btn href="<?= esc_url( home_url( '/contact/' )) ?> ">درخواست مشاوره</a></div>
</section>


<section class="section">
	<div class="grid container">
		<?php

        $stats = array( '۱۵+' => 'سال سابقه', '۱۲۰' => 'پروژه', '۸۰٬۰۰۰' => 'مترمربع ساخت' );
        foreach ( $stats as $number => $label ) :
        ?>
        <div class="stat">
            <strong>
                <?= esc_html( $number ); ?>
            </strong>
            <span>
                <?= esc_html( $label ); ?>
            </span>
        </div>
	</div>
</section>
<?php get_footer(); ?>


