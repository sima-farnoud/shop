<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta <?php bloginfo('charset'); ?>>
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
    <script>
        var $ = jQuery;
    </script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="modal_add_to_cart" class="modal">
    <div class="modal-content modal-add-to-cart">
        <i class="fa-solid fa-check"></i>
        محصول به سبد خرید اضافه شد
    </div>
</div>
<div id="modal_login" class="modal">
    <div class="modal-content">
        <div class="form-login-web">
            <i class="fa-solid fa-xmark close_login"></i>
            <div class="logo">
                <a href="#"> <img src="<?php echo get_template_directory_uri() . '/img/logo.png'; ?>"></a>
            </div>
            <form method="post" class="woocommerce-form woocommerce-form-register register register-form" <?php do_action( 'woocommerce_register_form_tag' ); ?> >

                <?php do_action( 'woocommerce_register_form_start' ); ?>

                <?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>

                    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                        <input placeholder="نام کاربری" type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
                    </p>

                <?php endif; ?>

                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                    <input placeholder="آدرس ایمیل" type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
                </p>

                <?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>

                    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                        <input placeholder="رمز عبور" type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
                    </p>

                <?php else : ?>

                    <p><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'woocommerce' ); ?></p>

                <?php endif; ?>

                <?php do_action( 'woocommerce_register_form' ); ?>

                <p class="woocommerce-form-row form-row">
                    <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
                    <button type="submit" class="woocommerce-Button woocommerce-button button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?> woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Register', 'woocommerce' ); ?></button>
                </p>

                <?php do_action( 'woocommerce_register_form_end' ); ?>

                <p class="message"> حساب کاربری دارید؟  <a href="#">وارد شوید</a></p>

            </form>

            <form class="woocommerce-form woocommerce-form-login login login-form" method="post" novalidate>

                <?php do_action( 'woocommerce_login_form_start' ); ?>

                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                    <input placeholder="آدرس ایمیل یا نام کاربری" type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
                </p>
                <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                    <input class="woocommerce-Input woocommerce-Input--text input-text" placeholder="رمز عبور " type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
                </p>

                <?php do_action( 'woocommerce_login_form' ); ?>

                <p class="form-row">
                    <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                        <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
                    </label>
                    <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
                    <button type="submit" class="woocommerce-button button woocommerce-form-login__submit<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Log in', 'woocommerce' ); ?></button>
                </p>
                <p class="woocommerce-LostPassword lost_password">
                    <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'woocommerce' ); ?></a>
                </p>

                <?php do_action( 'woocommerce_login_form_end' ); ?>

                <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
                    <p class="message"> کاربری جدید هستید؟  <a href="#">ثبت نام</a></p>
                <?php endif; ?>

            </form>
        </div>
    </div>
</div>
<div class="overlay"></div>
<header>
    <div class="container">
        <section class="main-header">
            <div class="m-h-right">
                <div class="logo">
                    <a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri() . '/img/logo.png'; ?>"></a>
                </div>
                <div class="search-main">
                    <form  action="<?php echo home_url('/'); ?>" method="get">
                        <input name="s" onkeyup="if (this.value.length > 2) fetch()" id="keyword" value="<?php the_search_query(); ?>" type="search" placeholder="جستجو در محصولات">
                        <button type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                    <div class="loader-ajax-search">
                        <span class="loader"></span>
                    </div>
                    <div id="datafetch" class="content-ajax-search"></div>
                </div>
            </div>
            <div class="m-h-left">
                <div class="favorite-btn-header">
                    <a href="#" target="_blank">
                        <i class="fa-regular fa-heart"></i>
                        <span>علاقه مندی ها</span>
                    </a>
                </div>
                <div class="cart-btn-header">
                    <a href="<?php echo wc_get_cart_url(); ?>" target="_blank">
                        <span class="cart-btn-text">سبد خرید</span>
                        <span class="cart-btn-num"><?php echo wc()->cart->get_cart_contents_count(); ?></span>
                    </a>
                    <div class="cart-content">
                        <?php woocommerce_mini_cart(); ?>
                    </div>
                </div>
            </div>
        </section>
        <section class="down-header">
            <nav class="main-menu">
                <div class="menu-header">
                    <?php
                    if (has_nav_menu('main-menu')) {
                        wp_nav_menu( array( 'theme_location' => 'main-menu' , 'container' => '' ) );
                    }
                    else {
                        echo "<p>جایگاه منوی اصلی (در بخش فهرست ها، یک فهرست ایجاد کنید و به منوی اصلی متصل کنید)</p>";
                    }
                    ?>
                </div>
            </nav>
            <?php
            global $current_user;
            if (is_user_logged_in()) :?>
                <div class="account-btn">
                    <input type="checkbox" id="user_arrow" hidden>
                    <label for="user_arrow">
                        <?php echo $current_user->display_name; ?>
                        <i class="fas fa-chevron-down"></i>
                    </label>
                    <div class="ac-access">
                        <ul>
                            <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
                                <li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
                                    <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"><?php echo esc_html( $label ); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
            <div class="register-btn" id="btn_modal_login">
                <i class="far fa-circle-user"></i>
                <span>ورود/ثبت نام</span>
            </div>
            <?php endif; ?>
        </section>
    </div>
</header>
