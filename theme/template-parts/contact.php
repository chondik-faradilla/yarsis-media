<?php
/**
 * Contact section with map.
 *
 * @package yarsis
 */
?>
<section class="section contact" id="kontak" aria-labelledby="kontak-title">
	<div class="container contact__grid">
		<div class="contact__info reveal">
			<h2 class="section-title" id="kontak-title"><?php echo yarsis_accent( yarsis_mod( 'cta_title' ) ); // phpcs:ignore ?></h2>
			<p class="lead"><?php echo esc_html( yarsis_mod( 'cta_text' ) ); ?></p>
			<ul class="contact-list">
				<li><?php echo yarsis_icon( 'pin', 20 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Sekretariat Yayasan', 'yarsis' ); ?></strong><br><?php echo nl2br( esc_html( yarsis_mod( 'address' ) ) ); ?></span></li>
				<li><?php echo yarsis_icon( 'phone', 20 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Telepon', 'yarsis' ); ?></strong><br><a href="<?php echo esc_attr( yarsis_tel( yarsis_mod( 'phone' ) ) ); ?>"><?php echo esc_html( yarsis_mod( 'phone' ) ); ?></a></span></li>
				<li><?php echo yarsis_icon( 'mail', 20 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Email', 'yarsis' ); ?></strong><br><a href="mailto:<?php echo esc_attr( antispambot( yarsis_mod( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( yarsis_mod( 'email' ) ) ); ?></a></span></li>
				<?php if ( yarsis_mod( 'hours' ) ) : ?>
					<li><?php echo yarsis_icon( 'clock', 20 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Jam layanan', 'yarsis' ); ?></strong><br><?php echo esc_html( yarsis_mod( 'hours' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>
		<div class="contact__map reveal">
			<iframe title="<?php esc_attr_e( 'Peta lokasi YARSIS', 'yarsis' ); ?>" src="<?php echo esc_url( yarsis_map_src() ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
	</div>
</section>
