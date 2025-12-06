<section class="hero-product">
    <div class="container">
        <div class="title-brand">
            <h4>محبوب ترین برند ها</h4>
        </div>
        <div class="box-brand">
            <div class="inner-brand">
                <div class="owl-carousel owl-theme brand-slider">
                    <?php
                    $brands = get_terms( array(
                        'taxonomy'   => 'product_brand',
                        'hide_empty' => false,
                    ) );
                    //var_dump($brands);
                    foreach ($brands as $brand) {
                        ?>
                        <div class="item brand-item">
                            <a href="<?php echo get_term_link($brand->term_id); ?>" target="_blank">
                                <figure>
                                    <?php
                                    $attach_id = get_term_meta($brand->term_id, 'brand_thumbnail', 1);
                                    echo wp_get_attachment_image($attach_id , 'full');
                                    ?>
                                </figure>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>