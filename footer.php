<?php
/**
 * Kverulant Child: patička (Návrh 1, bez boxu k daru).
 *
 * Nahrazuje footer.php rodiče. Z rodiče zůstává: uzavření #content, oblast widgetů patičky,
 * uzavření #wrapper, wp_footer() a skripty pod </html> (stránkování, Envira galerie, widgety, utm_source).
 * Odstraněno z rodiče: Facebook widget (a s ním načítání Facebook SDK), logo „Síť k ochraně demokracie“
 * (nahrazeno textovým odkazem), obrázek u archivu Národní knihovny (nahrazeno textovým odkazem).
 */
$kv_logo     = get_theme_mod( 'kverulant_logo' );
$kv_registry = 'https://or.justice.cz/ias/ui/rejstrik-$firma?ico=28925165'; // Výpis z rejstříku (ověřit odkaz).
$kv_mc_user  = '5099a587511f4f2b9e44a8ef6';                                    // Mailchimp: u= z původního odkazu v patičce.
$kv_mc_list  = '67322835ea';                                                   // Mailchimp: id= z původního odkazu v patičce.
$kv_socials  = array(
	'facebook'  => array( 'Facebook', get_option( 'facebook_url' ) ),
	'twitter'   => array( 'X', get_option( 'twitter_url' ) ),
	'youtube'   => array( 'YouTube', get_option( 'youtube_url' ) ),
	'instagram' => array( 'Instagram', get_option( 'insta_url' ) ),
	'linkedin'  => array( 'LinkedIn', get_option( 'linkedin_url' ) ),
	'podcast'   => array( 'Podcast Kverulant se ptá', get_option( 'kv_podcast_url' ) ),
);
$kv_socials = array_filter( $kv_socials, function ( $s ) {
	return ! empty( $s[1] );
} );
?>
			<div class="clearfix"></div>
        </div>
    </div>

    <?php get_template_part( 'footer-widget' ); ?>

    <footer id="kv-footer" class="kv-footer">
        <div class="kv-footer__inner">
            <div class="kv-footer__grid">

                <div class="kv-footer__brand">
                    <span class="kv-footer__logo">
                        <?php if ( $kv_logo ) : ?>
                            <img src="<?php echo esc_url( $kv_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
                        <?php else : ?>
                            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                        <?php endif; ?>
                    </span>
                </div>

                <div class="kv-footer__newsletter">
                    <h2 class="kv-footer__title">Newsletter</h2>
                    <p class="kv-footer__lead">Chcete dostávat informace o nejdůležitějších kauzách?</p>
                    <form class="kv-footer__form" action="https://kverulant.us4.list-manage.com/subscribe/post?u=<?php echo esc_attr( $kv_mc_user ); ?>&amp;id=<?php echo esc_attr( $kv_mc_list ); ?>" method="post" target="_blank">
                        <label class="kv-sr-only" for="kv-nl-email">Váš e-mail</label>
                        <input class="kv-footer__input" type="email" id="kv-nl-email" name="EMAIL" placeholder="váš@email.cz" autocomplete="email" required>
                        <div class="kv-sr-only" aria-hidden="true"><input type="text" name="b_<?php echo esc_attr( $kv_mc_user . '_' . $kv_mc_list ); ?>" tabindex="-1" value=""></div>
                        <button class="kv-btn kv-footer__btn" type="submit">Odebírat</button>
                    </form>
                </div>

                <?php if ( has_nav_menu( 'kv_footer' ) ) : ?>
                    <nav class="kv-footer__web" aria-labelledby="kv-footer-web">
                        <h2 class="kv-footer__title" id="kv-footer-web">Web</h2>
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'kv_footer',
                            'container'      => false,
                            'items_wrap'     => '<ul class="kv-footer__links">%3$s</ul>',
                            'depth'          => 1,
                            'fallback_cb'    => false,
                        ) );
                        ?>
                    </nav>
                <?php endif; ?>

                <div class="kv-footer__contact">
                    <h2 class="kv-footer__title">Kontakt</h2>
                    <address class="kv-footer__address">
                        Kverulant.org o.p.s.<br>
                        Pražská 1148, Praha 10, 102 00<br>
                        <a href="mailto:info@kverulant.org">info@kverulant.org</a><br>
                        IČO 28925165 &middot; <a class="kv-footer__underline" href="<?php echo esc_url( $kv_registry ); ?>" target="_blank" rel="noopener">Výpis z rejstříku</a>
                    </address>
                </div>

                <?php if ( $kv_socials ) : ?>
                    <div class="kv-footer__social">
                        <h2 class="kv-footer__title">Sítě</h2>
                        <ul class="kv-footer__icons">
                            <?php foreach ( $kv_socials as $key => $s ) : ?>
                                <li><a class="kv-footer__icon" href="<?php echo esc_url( $s[1] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s[0] ); ?>"><?php echo kv_footer_icon( $key ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            </div>

            <ul class="kv-footer__legal">
                <li>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Kverulant.org o.p.s.</li>
                <li><a href="<?php echo esc_url( home_url( '/podminky-pro-uzivatele-internetovych-stranek' ) ); ?>">Ochrana údajů</a></li>
                <li><a href="<?php echo esc_url( home_url( '/vyrocni-zpravy-a-dalsi-informace/' ) ); ?>">Výroční zprávy a další informace</a></li>
                <li><a href="http://wayback.webarchiv.cz/wayback/*/http://www.kverulant.org" target="_blank" rel="noopener">Archiv Národní knihovny</a></li>
                <li><a href="https://www.ochranademokracie.cz/" target="_blank" rel="noopener">Síť k ochraně demokracie</a></li>
            </ul>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
<script type="text/javascript">
    jQuery(document).ready(function($) {
        if(jQuery('body .top li:first-of-type > span').length!=0){
            lis='<li class="prev disabled"><span>«</span></li>'+jQuery('.page-numbers').html();
            jQuery('.page-numbers').html(lis);
        }   
        if(jQuery('body .top  li:last-of-type > span').length!=0){
            lis=jQuery('.page-numbers').html()+'<li class="next disabled"><span>»</span></li>';
            jQuery('.page-numbers').html(lis);
        }
        console.log(jQuery('body .top li:first-of-type span'));
		 
		jQuery( ".full-width .envira-gallery-image,.two-columns .envira-gallery-image" ).each(function( index, element ) {
			
			var title = jQuery(this).data("envira-caption");
			var link = jQuery(this).data("envira-link");
			
			if(title.length > 160){ 
				
				title = title.substring(0,160)+'...';
				
			}
			
			if(link != ""){
				var customtitle = '<div class="customtitle"><p><a href="'+link+'">'+title+'</p></a></div>';
			
			}else{
				var customtitle = '<div class="customtitle"><p>'+title+'</p></div>';
			}
			jQuery( this ).parent().parent().parent().after(customtitle);
			
		});
		
		jQuery( ".multiple-columns .envira-gallery-image" ).each(function( index, element ) {
			
			var title = jQuery(this).data("envira-caption");
			var link = jQuery(this).data("envira-link");
			
			if(title.length > 160){ 
				
				title = title.substring(0,160)+'...';
				
			}			
			if(link != ""){
				var customtitle = '<div class="customtitle"><p><a href="'+link+'">'+title+'</p></a></div>';
			
			}else{
				var customtitle = '<div class="customtitle"><p>'+title+'</p></div>';
			}
			jQuery( this ).after(customtitle);
			
		});
		  
    });
	
</script>
<script type="text/javascript">
    jQuery(document).ready(function($) {
        setTimeout(removeempty(),1000);
        function removeempty(){
            jQuery('.widget').each(function(index, el) {
                if(!jQuery.trim( jQuery(this).find('.textwidget').html() ).length){
                    jQuery('.textwidget').parent('.widget').remove();
                }
            });     
        }
        jQuery(document).on('click','a',function(e){
			//console.log("Clicked");
            id=jQuery(this).attr('id');
            parent=jQuery(this).parent('.sr-twitter');
            // parent.length!>0
			if(parent.length>0){    
                if(id!='fb' && id!='tw' && id!='yt' && id!='ig'){
                    e.preventDefault();
                    reddirect_url='<?php if(isset($_GET["utm_source"])){echo "?utm_source=".$_GET["utm_source"];}else{echo "";}?>';
                    console.log(jQuery(this).attr('href')+reddirect_url);
                    window.location.href = jQuery(this).attr('href')+reddirect_url;
                }
            }
        });
		jQuery(".wp-rss-template-container").next('.wp-rss-template-container').hide();
    });
</script>
<?php
if( ($_GET['utm_source']?? '') != 'www.seznam.cz' ){
	?><style>.widget-area section.widget:not(:last-of-type){border-bottom:none !important}</style><?php
}
?>