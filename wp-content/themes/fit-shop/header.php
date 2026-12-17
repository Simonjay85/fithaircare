<?php
/**
 * Document head. Header markup lives in template-parts/site-header.php
 * (lead theme owns the production header; hooks documented there).
 *
 * @package Fit_Shop
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php wp_head(); ?>
	</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/site-header' ); ?>
