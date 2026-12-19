<?php
if ( ! empty( $GLOBALS['fit_native_boundary'] ) ) { return; }
/** Shared site footer and closing document markup. */

get_template_part( 'template-parts/site-footer' );
wp_footer();
?>
</body>
</html>
