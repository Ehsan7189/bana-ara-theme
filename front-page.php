<?php get_header(); ?>
<main>

    <section class="hero">
        <div class="container">
            <h1>می‌سازیم تا بماند</h1>
            <p>طراحی، ساخت و بازسازی ساختمان با تیم بناآرا</p>
            <a class="btn" href="<?= esc_url( home_url( '/contact/' )) ?> ">درخواست مشاوره</a></div>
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
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>درباره بناآرا</h2>
            <p>از نقشه تا تحویل کلید، کنار شما هستیم.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>خدمات</h2>
            <?php $services = array( 'طراحی', 'اجرا', 'بازسازی' )  ?>
            <div class="grid">
                <?php
                foreach ( $services as $service ) :
                    ?>
                    <div class="card">
                        <h3>
                            <?= esc_html( $service ); ?>
                        </h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <section class="section">
        <div class="container">
            <h2>مراحل همکاری</h2>
            <ol>
                <li>مشاوره</li>
                <li>طراحی</li>
                <li>اجرا</li>
                <li>تحویل</li>
            </ol>
        </div>
    </section>


    <section class="section">
        <div class="container">
            <h2>آخرین نوشته‌ها</h2>
            <?php

            $posts_query=new WP_Query( array(
                    'posts_per_page' => 3,
                    'ignore_sticky_posts' => true,
            ))

            ?>
            <div class="grid">
                <?php while ( $posts_query->have_posts() ) : $posts_query->the_post(); ?>
                    <articla class="card">
                        <?php the_post_thumbnail("medium"); ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title() ?></a></h3>
                        <?php the_excerpt(); ?>
                    </articla>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>پروژه‌ای در ذهن دارید؟</h2>
            <a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">با ما صحبت کنید</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>


