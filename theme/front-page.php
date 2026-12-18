<?php
/**
 * Homepage.
 *
 * @package yarsis
 */

get_header();

$yarsis_hero_img = yarsis_mod( 'hero_image' );
if ( ! $yarsis_hero_img ) {
	$yarsis_first = get_posts( array( 'post_type' => 'unit', 'posts_per_page' => 1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	$yarsis_hero_img = $yarsis_first ? yarsis_unit_image( $yarsis_first[0]->ID, 'full' ) : '';
}
$yarsis_facts    = yarsis_lines( yarsis_mod( 'facts' ), 2 );
$yarsis_split    = 'split' === yarsis_mod( 'hero_layout' ) && yarsis_mod( 'hero_image' );
$yarsis_focus    = array_slice( yarsis_lines( yarsis_mod( 'focus_items' ), 2 ), 0, 3 );
$yarsis_leaders  = new WP_Query(
	array(
		'post_type'      => 'pengurus',
		'posts_per_page' => 3,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'meta_key'       => '_yarsis_beranda',
		'meta_value'     => '1',
	)
);
$yarsis_posts    = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
$yarsis_unusa       = get_page_by_path( 'unusa', OBJECT, 'unit' );
$yarsis_focus_links = array(
	get_post_type_archive_link( 'unit' ),
	$yarsis_unusa ? get_permalink( $yarsis_unusa ) : get_post_type_archive_link( 'unit' ),
	'',
);
$yarsis_focus_icons = array( 'health', 'edu', 'trade' );
?>

<section class="hero<?php echo $yarsis_split ? ' hero--split' : ''; ?>" aria-labelledby="hero-title" style="--hero-focus: <?php echo esc_attr( yarsis_mod( 'hero_focus' ) ); ?>">
	<div class="hero__media" aria-hidden="true">
		<?php if ( $yarsis_hero_img ) : ?>
			<img src="<?php echo esc_url( $yarsis_hero_img ); ?>" alt="" fetchpriority="high">
		<?php endif; ?>
	</div>
	<div class="hero__pattern" aria-hidden="true"></div>
	<div class="hero__overlay" aria-hidden="true"></div>

	<div class="container hero__inner">
		<div class="hero__copy">
			<p class="proof-pill">
				<span class="proof-pill__star"><?php echo yarsis_star( 'proof-pill__icon' ); // phpcs:ignore ?></span>
				<?php echo esc_html( yarsis_mod( 'hero_eyebrow' ) ); ?>
			</p>
			<h1 class="hero__title" id="hero-title"><?php echo yarsis_accent( yarsis_mod( 'hero_title' ) ); // phpcs:ignore ?></h1>
			<p class="hero__lead"><?php echo esc_html( yarsis_mod( 'hero_lead' ) ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--gold btn--lg" href="#anak-usaha"><?php esc_html_e( 'Jelajahi Anak Usaha', 'yarsis' ); ?> <?php echo yarsis_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<a class="btn btn--glass btn--lg" href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang YARSIS', 'yarsis' ); ?></a>
			</div>
		</div>

		<?php if ( $yarsis_facts ) : ?>
			<dl class="hero__facts">
				<?php foreach ( $yarsis_facts as $f ) : ?>
					<div class="glass-stat">
						<dt class="glass-stat__value"><?php echo esc_html( $f[0] ); ?></dt>
						<dd class="glass-stat__label"><?php echo esc_html( $f[1] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>
	<a class="hero__scroll" href="#fokus" aria-label="<?php esc_attr_e( 'Gulir ke bawah', 'yarsis' ); ?>"><span></span></a>
</section>

<?php
$yarsis_rail = array();
foreach ( get_posts( array( 'post_type' => 'unit', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $ru ) {
	$yarsis_rail[] = preg_replace( '/\s*\(.*\)$/', '', get_the_title( $ru ) );
}
$yarsis_rail = array_merge( $yarsis_rail, array( 'Akreditasi Paripurna', 'Akreditasi Unggul BAN-PT', 'YARSISMART', 'Sejak 1972' ) );
?>
<div class="rail" aria-hidden="true">
	<div class="rail__track">
		<?php for ( $r = 0; $r < 2; $r++ ) : ?>
			<ul class="rail__list">
				<?php foreach ( $yarsis_rail as $item ) : ?>
					<li><?php echo yarsis_star( 'rail__star' ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>


<?php
$yarsis_vid = yarsis_youtube_id( yarsis_mod( 'video_url' ) );
if ( $yarsis_vid ) :
	?>
<section class="section video-sec" aria-labelledby="video-title">
	<div class="container video-sec__grid">
		<div class="video-sec__copy reveal">
			<h2 class="section-title" id="video-title"><?php echo yarsis_accent( yarsis_mod( 'video_title' ) ); // phpcs:ignore ?></h2>
			<p class="lead"><?php echo esc_html( yarsis_mod( 'video_text' ) ); ?></p>
		</div>
		<div class="yt reveal" data-yt="<?php echo esc_attr( $yarsis_vid ); ?>">
			<img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $yarsis_vid . '/maxresdefault.jpg' ); ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?php echo esc_url( 'https://i.ytimg.com/vi/' . $yarsis_vid . '/hqdefault.jpg' ); ?>'">
			<button type="button" class="yt__play" aria-label="<?php esc_attr_e( 'Putar video profil YARSIS', 'yarsis' ); ?>"><svg viewBox="0 0 68 48" width="68" height="48" aria-hidden="true"><path d="M66.5 7.7a8.5 8.5 0 0 0-6-6C55.2.4 34 .4 34 .4s-21.2 0-26.5 1.3a8.5 8.5 0 0 0-6 6C.2 13 .2 24 .2 24s0 11 1.3 16.3a8.5 8.5 0 0 0 6 6C12.8 47.6 34 47.6 34 47.6s21.2 0 26.5-1.3a8.5 8.5 0 0 0 6-6C67.8 35 67.8 24 67.8 24s0-11-1.3-16.3z" fill="#C9A24B"/><path d="M27 34V14l18 10z" fill="#062A20"/></svg></button>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $yarsis_focus ) : ?>
<section class="section focus" id="fokus" aria-labelledby="focus-title">
	<div class="container">
		<div class="section-head reveal">
			<h2 class="section-title" id="focus-title"><?php echo yarsis_accent( yarsis_mod( 'focus_intro' ) ); // phpcs:ignore ?></h2>
		</div>
		<div class="focus__grid">
			<?php foreach ( $yarsis_focus as $i => $f ) : ?>
				<article class="focus-card reveal">
					<span class="focus-card__icon"><?php echo yarsis_icon( $yarsis_focus_icons[ $i ], 28 ); // phpcs:ignore ?></span>
					<h3 class="focus-card__title"><?php echo esc_html( $f[0] ); ?></h3>
					<p><?php echo esc_html( $f[1] ); ?></p>
					<?php if ( ! empty( $yarsis_focus_links[ $i ] ) ) : ?>
						<a class="text-link" href="<?php echo esc_url( $yarsis_focus_links[ $i ] ); ?>"><?php esc_html_e( 'Selengkapnya', 'yarsis' ); ?> <?php echo yarsis_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/unit-slider' ); ?>

<section class="section history" aria-labelledby="history-title">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<p class="eyebrow"><?php echo esc_html( yarsis_mod( 'about_tagline' ) ); ?></p>
				<h2 class="section-title" id="history-title"><?php echo 'Lima dekade <em>perjalanan</em>'; ?></h2>
			</div>
			<div class="history__nav">
				<button class="icon-btn" type="button" data-scroll="-1" aria-label="<?php esc_attr_e( 'Sebelumnya', 'yarsis' ); ?>"><?php echo yarsis_icon( 'arrow', 20 ); // phpcs:ignore ?></button>
				<button class="icon-btn" type="button" data-scroll="1" aria-label="<?php esc_attr_e( 'Berikutnya', 'yarsis' ); ?>"><?php echo yarsis_icon( 'arrow', 20 ); // phpcs:ignore ?></button>
			</div>
		</div>
	</div>
	<div class="history__track">
		<div class="container">
			<?php get_template_part( 'template-parts/timeline' ); ?>
		</div>
	</div>
</section>


<?php
$yarsis_quotes = yarsis_lines( yarsis_mod( 'quotes' ), 3 );
$yarsis_ketua_photos = array();
for ( $ki = 1; $ki <= 4; $ki++ ) {
	$kp = trim( (string) yarsis_mod( 'ketua_photo_' . $ki ) );
	if ( '' === $kp && 1 === $ki ) {
		$kp = 'theme:img/ketua-1.webp';
	}
	if ( '' !== $kp ) {
		$yarsis_ketua_photos[] = yarsis_asset_url( $kp );
	}
}
$yarsis_ketua_name = $yarsis_quotes ? $yarsis_quotes[0][1] : '';
$yarsis_ketua_role = $yarsis_quotes ? $yarsis_quotes[0][2] : '';
if ( $yarsis_ketua_photos ) :
	?>
<section class="section ketua" aria-labelledby="ketua-title">
	<div class="container ketua__grid">
		<div class="ketua__media reveal" data-ketua>
			<?php foreach ( $yarsis_ketua_photos as $pi => $src ) : ?>
				<img class="ketua__photo<?php echo 0 === $pi ? ' is-active' : ''; ?>" src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $yarsis_ketua_name ); ?>" loading="lazy" decoding="async" data-ketua-photo>
			<?php endforeach; ?>
			<?php if ( count( $yarsis_ketua_photos ) > 1 ) : ?>
				<div class="ketua__dots">
					<?php foreach ( $yarsis_ketua_photos as $pi => $src ) : ?>
						<button type="button" class="<?php echo 0 === $pi ? 'is-active' : ''; ?>" data-ketua-dot="<?php echo (int) $pi; ?>" aria-label="<?php echo esc_attr( sprintf( 'Foto %d', $pi + 1 ) ); ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( yarsis_mod( 'ketua_caption' ) ) : ?>
				<p class="ketua__caption"><?php echo esc_html( yarsis_mod( 'ketua_caption' ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ketua__body reveal">
			<h2 class="section-title" id="ketua-title"><?php echo yarsis_accent( yarsis_mod( 'ketua_title' ) ); ?></h2>
			<?php if ( $yarsis_ketua_name ) : ?>
				<p class="ketua__name"><?php echo esc_html( $yarsis_ketua_name ); ?></p>
				<p class="ketua__role"><?php echo esc_html( $yarsis_ketua_role ); ?></p>
			<?php endif; ?>
			<p class="ketua__text"><?php echo esc_html( yarsis_mod( 'ketua_text' ) ); ?></p>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $yarsis_quotes ) : ?>
<section class="section quotes" aria-label="<?php esc_attr_e( 'Pesan Ketua', 'yarsis' ); ?>" data-quotes>
	<div class="container quotes__grid">
	<div class="quotes__inner">
		<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Pesan Ketua', 'yarsis' ); ?></p>
		<?php foreach ( $yarsis_quotes as $qi => $q ) : ?>
			<figure class="quote<?php echo 0 === $qi ? ' is-active' : ''; ?>" data-quote>
				<blockquote><p><?php echo esc_html( $q[0] ); ?></p></blockquote>
				<figcaption><strong><?php echo esc_html( $q[1] ); ?></strong><?php if ( $q[2] ) : ?><span><?php echo esc_html( $q[2] ); ?></span><?php endif; ?></figcaption>
			</figure>
		<?php endforeach; ?>
		<?php if ( count( $yarsis_quotes ) > 1 ) : ?>
			<div class="quotes__dots">
				<?php foreach ( $yarsis_quotes as $qi => $q ) : ?>
					<button type="button" class="<?php echo 0 === $qi ? 'is-active' : ''; ?>" data-quote-dot="<?php echo (int) $qi; ?>" aria-label="<?php echo esc_attr( sprintf( 'Kutipan %d', $qi + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="quotes__medal" aria-hidden="true">
		<span class="quotes__orbit"></span>
		<span class="quotes__orbit quotes__orbit--2"></span>
		<div class="quotes__disc emblem3d" data-emblem-3d>
			<img class="emblem3d__flat" src="<?php echo esc_url( YARSIS_URI . '/assets/brand/emblem.png' ); ?>" alt="" width="256" height="256" loading="lazy" decoding="async">
		</div>
	</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $yarsis_leaders->have_posts() ) : ?>
<section class="section section--green leaders" aria-labelledby="leaders-title">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<h2 class="section-title" id="leaders-title"><?php echo 'Amanah yang <em>dijaga bersama</em>'; ?></h2>
			</div>
			<a class="btn btn--ghost-light" href="<?php echo esc_url( home_url( '/struktur-organisasi/' ) ); ?>"><?php esc_html_e( 'Struktur organisasi', 'yarsis' ); ?></a>
		</div>
		<div class="leaders__grid">
			<?php
			while ( $yarsis_leaders->have_posts() ) :
				$yarsis_leaders->the_post();
				?>
				<article class="leader reveal">
					<?php echo yarsis_person_photo( get_the_ID(), 'leader__photo' ); // phpcs:ignore ?>
					<div class="leader__body">
						<p class="leader__role"><?php echo esc_html( yarsis_meta( 'jabatan' ) ); ?></p>
						<h3 class="leader__name"><?php the_title(); ?></h3>
						<?php if ( yarsis_meta( 'bio' ) ) : ?>
							<p class="leader__bio"><?php echo esc_html( yarsis_meta( 'bio' ) ); ?></p>
						<?php endif; ?>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $yarsis_posts->have_posts() ) : ?>
<section class="section news" aria-labelledby="news-title">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<h2 class="section-title" id="news-title"><?php echo 'Kabar <em>terbaru</em>'; ?></h2>
			</div>
			<a class="btn btn--outline" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Semua artikel', 'yarsis' ); ?></a>
		</div>
		<div class="posts__grid">
			<?php
			while ( $yarsis_posts->have_posts() ) :
				$yarsis_posts->the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/contact' ); ?>

<?php
get_footer();