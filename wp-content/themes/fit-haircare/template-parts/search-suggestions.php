<nav class="fit-search-quick" aria-label="Tìm nhanh">
	<?php foreach ( array( 'Dầu gội', 'Dầu xả', 'Serum', 'Bộ đôi', 'Bộ ba' ) as $term ) : ?>
		<a href="<?php echo esc_url( add_query_arg( array( 's' => $term, 'post_type' => 'product' ), home_url( '/' ) ) ); ?>"><?php echo esc_html( $term ); ?></a>
	<?php endforeach; ?>
</nav>
