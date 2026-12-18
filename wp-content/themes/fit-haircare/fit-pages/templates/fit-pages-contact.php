<?php
/**
 * Template Name: FIT Pages — Liên hệ
 * Contact page (/lien-he/). Body lives in template-parts/contact-experience.php
 * (shared with the page-lien-he.php fallback); contact facts come from
 * fit_contact_details() and the request form mails the site admin
 * (handler: fit_pages_contact_request() in fit-pages/bootstrap.php).
 * The editor body is not rendered in this design; DB content is untouched.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-contact-page fit-pages">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/contact-experience' );
	endwhile;
	?>
</main>
<?php get_footer(); ?>
