<?php
/**
 * Related Products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
if ( $related_products ) : ?>
    <?php
    $heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'woocommerce' ) );
    if ( $heading ) :
        ?>
        <header class="title-pro">
            <h4><a href="#">محصولات مرتبط</a></h4>
        </header>
    <?php endif; ?>

    <section class="related products hero-product hero-archive">
        <?php //woocommerce_product_loop_start(); ?>

        <?php foreach ( $related_products as $related_product ) : ?>
            <?php
            $post_object = get_post( $related_product->get_id() );
            setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
            ?>
            <div class="product-item">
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
            //wc_get_template_part( 'content', 'product' );
            ?>

        <?php endforeach; ?>

        <?php //woocommerce_product_loop_end(); ?>

    </section>
<?php
endif;

wp_reset_postdata();
