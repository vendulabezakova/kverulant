<?php
    session_start();
    if( isset($_GET['utm_source']) && $_GET['utm_source'] == 'www.seznam.cz' ){
        $_SESSION['utm_source'] = $_GET['utm_source'];

    }elseif( isset($_GET['utm_source']) && $_GET['utm_source'] != 'www.seznam.cz' ){
        $_SESSION['utm_source'] = false;
    }
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
    <script
  src="https://code.jquery.com/jquery-1.12.4.min.js"
  integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ="
  crossorigin="anonymous"></script>
    <script>
        jQuery(function(){
            jQuery.cookieBar({
                fixed: true,
                message:"<span style=\"display: inline-block;vertical-align:middle;width: 70%;margin-right: 20px;vertical-align: middle;\">"+"Tento web používá k poskytování funkcí sociálních médií a analýze návštěvnosti soubory cookies. Používáním tohoto webu souhlasíte s ukládáním a používáním souborů cookies."+" <a href=\""+""+"/podminky-pro-uzivatele-internetovych-stranek\">"+"Více o ochraně osobních údajů"+"</a></span>"
            });
        });
    </script>
	<!-- Sklik Ads banners -->
	<script src="https://ssp.seznam.cz/static/js/ssp.js"></script>

</head>
<body <?php body_class(); ?>>

<div id="wrapper">
        <div id="snippet--flashMessages">
        <script type="text/javascript">
            jQuery(function($) {
            });
        </script>
    </div>

    <div class="container">
        <div id="ssp-zone-160075"></div>
    </div>

    <?php $kv_donate_url = esc_url( home_url( '/' ) . 'podarujte-kverulanta-zaslouzi-si-to/' ); ?>
    <header id="kv-header" class="kv-header">
        <div class="kv-header__bar">
            <div class="kv-header__inner">
                <a class="kv-header__logo" itemprop="url" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" rel="home">
                    <?php if ( get_theme_mod( 'kverulant_logo' ) ) : ?>
                        <img itemprop="logo" src="<?php echo esc_url( get_theme_mod( 'kverulant_logo' ) ); ?>" height="52" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
                    <?php else : ?>
                        <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                    <?php endif; ?>
                </a>
                <button type="button" class="kv-header__toggle" aria-expanded="false" aria-controls="kv-nav" aria-label="Menu"><span></span></button>
                <nav id="kv-nav" class="kv-nav" aria-label="Hlavní menu">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '<ul class="kv-nav__list">%3$s</ul>',
                        'depth'          => 2,
                        'fallback_cb'    => false,
                        'walker'         => new KV_Nav_Walker(),
                    ) );
                    ?>
                    <a class="kv-btn kv-btn--donate" href="<?php echo $kv_donate_url; ?>">Darovat</a>
                </nav>
            </div>
        </div>
    </header>
    <div class="kv-float-donate"><a class="kv-btn kv-btn--donate" href="<?php echo $kv_donate_url; ?>">Darovat</a></div>
    <a id="kv-top" class="kv-top" href="#wrapper" aria-label="Nahoru"></a>
    <?php if(is_front_page() && !get_theme_mod( 'header_banner_visibility' )): ?>
        <div id="page-sub-header" <?php if(has_header_image()) { ?>style="background-image: url('<?php header_image(); ?>');" <?php } ?>>
            <div class="container">
                <h1>
                    <?php
                    if(get_theme_mod( 'header_banner_title_setting' )){
                        echo get_theme_mod( 'header_banner_title_setting' );
                    }else{
                        echo 'Title Goes here';
                    }
                    ?>
                </h1>
                <p>
                    <?php
                    if(get_theme_mod( 'header_banner_tagline_setting' )){
                        echo get_theme_mod( 'header_banner_tagline_setting' );
                }else{
                        echo esc_html__('To customize the contents of this header banner and other elements of your site, go to Dashboard > Appearance > Customize','kverulant');
                    }
                    ?>
                </p>
                <a href="#content" class="page-scroller"><i class="fa fa-fw fa-angle-down"></i></a>
            </div>
        </div>
    <?php endif; ?>
    <div id="content" class="container">
        <div class="row">