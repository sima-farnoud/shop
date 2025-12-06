<?php get_header(); ?>
<!--/********* breadcrumb start *******/-->
<div class="web-breadcrumb">
    <div class="container">
        <?php
        if (function_exists('web_breadcrumb')) {
            echo web_breadcrumb();
        }
        ?>
    </div>
</div>
<!--/********* breadcrumb end *********/-->
<!--/********* search start *********/-->
<div class="container">
    <section class="hero-single">
        <div class="main-single">
            <div class="title-archive"> جستجو شده برای : <span><?php the_search_query(); ?></span></div>
            <div class="main-archive">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="post-item">
                        <figure>
                            <a href="<?php the_permalink(); ?>" target="_blank">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail();
                                }
                                else {
                                    ?><img src="<?php echo get_template_directory_uri() . '/img/0.jpg'; ?>"><?php
                                }
                                ?>
                            </a>
                        </figure>
                        <h2>
                            <a href="<?php the_permalink(); ?>" target="_blank"><?php the_title(); ?></a>
                        </h2>
                        <div class="down">
                            <div class="post-meta"><?php the_time('d F Y'); ?></div>
                            <div class="post-meta"><?php the_author(); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <!--/********* pagination start *********/-->
            <div class="pagination">
                <?php echo paginate_links(array(
                    'next_text' => 'بعدی',
                    'prev_text' => 'قبلی'
                )); ?>
            </div>
            <!--/********* pagination end *********/-->
        </div>
        <!--/*** sidebar start ***/-->
        <?php if ( is_active_sidebar( 'web_blog' ) ) { ?>
            <aside class="side-single">
                <?php dynamic_sidebar('web_blog'); ?>
            </aside>
        <?php } ?>
        <!--/*** sidebar end ***/-->
    </section>
</div>
<!--/********* search end *********/-->
<?php get_footer(); ?>
