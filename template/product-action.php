<?php global $product; ?>
<div class="product-action">
    <div class="item-action">
        <button class="woocommerce-product-gallery__trigger">
            <i class="fa-brands fa-sistrix"></i>
            <span>بزرگ نمایی محصول</span>
        </button>
    </div>
    <div class="item-action">
        <?php
        $id = $product->ID;
        ?>
        <?php echo do_shortcode("[woosw id=$id]"); ?>
    </div>
</div>