<section class="hero-product">
    <div class="container">
        <div class="amazing-product">
            <div class="owl-carousel owl-theme amazing-slider">
                <div class="item">
                    <figure class="amazing-thumbnail">
                        <img src="<?php echo get_template_directory_uri() . '/img/amazing.png' ?>">
                    </figure>
                    <div class="amazing-btn">
                        <a href="#" target="_blank">مشاهده همه
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
                <?php
                global $product;
                $new_product = new WP_Query(array(
                    'post_type' => 'product',
                    'posts_per_page' => 6,
                    'no_found_rows' => true,
                    'meta_query' => array(
                        array(
                            'key' => 'status_timer_offer',
                            'value' => 'yes',
                            'compare' => '=',
                        ),
                    ),
                ));
                if ($new_product->have_posts()) {
                    while ($new_product->have_posts()) : $new_product->the_post(); ?>
                        <div class="item product-item">
                            <div class="color-dis">
                                <?php
                                global $product;
                                ?>
                                <?php if ($product->is_on_sale()) : ?>
                                    <div class="discount">
                                        <?php echo web_wooocmmerce_discount(get_the_ID()); ?>%
                                    </div>
                                <?php endif; ?>
                            </div>
                            <figure>
                                <a href="<?php the_permalink(); ?>" target="_blank">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('product');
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
                            <?php include get_template_directory() . '/template/timer.php'; ?>
                            <div class="down">
                                <?php if ($product->is_in_stock() && $product->get_price_html()) { ?>
                                    <div class="addtocart_button">
                                        <?php
                                        echo sprintf('<a href="%s" data-quantity="1" class="%s" %s><i class="fa-solid fa-circle-plus"></i></a>',
                                            esc_url($product->add_to_cart_url()),
                                            esc_attr(implode(' ', array_filter(array(
                                                'button', 'product_type_' . $product->get_type(),
                                                $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                                                $product->supports('ajax_add_to_cart') ? 'ajax_add_to_cart' : '',
                                            )))),
                                            wc_implode_html_attributes(array(
                                                'data-product_id' => $product->get_id(),
                                                'data-product_sku' => $product->get_sku(),
                                                'aria-label' => $product->add_to_cart_description(),
                                                'rel' => 'nofollow',
                                            )),
                                            esc_html($product->add_to_cart_text())
                                        );
                                        ?>
                                    </div>
                                    <div class="price">
                                        <?php echo $product->get_price_html(); ?>
                                    </div>
                                <?php }
                                elseif (!$product->is_in_stock()) {
                                    echo "<div class='not_stock'><i class='fa-solid fa-multiply'></i> موجود نیست !</div>";
                                }
                                else {
                                    echo "<div class='contact-us-price'>تماس بگیرید</div>";
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    endwhile;
                }
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </div>
</section>