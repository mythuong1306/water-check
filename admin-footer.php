<?php
 if ( ! defined( 'ABSPATH' ) ) { exit; } global $hook_suffix; ?>

<div class="clear"></div></div><!-- wpbody-content -->
<div class="clear"></div></div><!-- wpbody -->
<div class="clear"></div></div><!-- wpcontent -->

<div id="wpfooter" role="contentinfo">
	<?php
 do_action( 'in_admin_footer' ); ?>
	<p id="footer-left" class="alignleft">
		<?php
 $text = sprintf( __( 'Thank you for creating with <a href="%s">WordPress</a>.' ), esc_url( __( 'https://wordpress.org/' ) ) ); echo apply_filters( 'admin_footer_text', '<span id="footer-thankyou">' . $text . '</span>' ); ?>
	</p>
	<p id="footer-upgrade" class="alignright">
		<?php
 echo apply_filters( 'update_footer', '' ); ?>
	</p>
	<div class="clear"></div>
</div>
<?php
 do_action( 'admin_footer', '' ); do_action( "admin_print_footer_scripts-{$hook_suffix}" ); do_action( 'admin_print_footer_scripts' ); do_action( "admin_footer-{$hook_suffix}" ); ?>

<div class="clear"></div></div><!-- wpwrap -->
<?php
wp_print_inline_script_tag( <<<'JS'
	if ( typeof wpOnload === 'function' ) {
		wpOnload();
	}
	JS
); ?>
</body>
</html>
