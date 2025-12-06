<?php
// remove rating from comment content
remove_action( 'woocommerce_review_before_comment_meta', 'woocommerce_review_display_rating', 10);
add_action('woocommerce_review_before_comment_meta' , 'web_before_comment_meta');
function web_before_comment_meta() {
    echo '<div class="right-review">';
    woocommerce_review_display_rating();


}
add_action('woocommerce_review_before_comment_text' , 'web_before_comment_text');
function web_before_comment_text() {
    echo '</div>';
}



