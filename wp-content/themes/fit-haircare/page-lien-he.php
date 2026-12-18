<?php
/**
 * Contact page (slug lien-he) — fallback template. The live route is served
 * by fit-pages/templates/fit-pages-contact.php; both render the shared body
 * in template-parts/contact-experience.php so the design never diverges.
 * Contact facts come from fit_contact_details(); the editor body is not
 * rendered in this design (DB content untouched).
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
