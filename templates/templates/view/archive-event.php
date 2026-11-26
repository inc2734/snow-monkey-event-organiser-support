<?php
/**
 * @package snow-monkey-event-organiser-support
 * @author inc2734
 * @license GPL-2.0+
 *
 * @see https://github.com/stephenharris/Event-Organiser/blob/develop/templates/archive-event.php
 */
?>

<div id="primary" role="main" class="content-area">

	<!-- Page header-->
	<header class="page-header">
		<h1 class="page-title">
		<?php
		$date_format = '';
		if ( eo_is_event_archive( 'day' ) ) {
			$date_format = 'jS F Y';
		} elseif ( eo_is_event_archive( 'month' ) ) {
			$date_format = 'F Y';
		} elseif ( eo_is_event_archive( 'year' ) ) {
			$date_format = 'Y';
		}

		// phpcs:disable WordPress.WP.I18n.TextDomainMismatch
		if ( $date_format ) {
			/* translators: %s: Event archive date. */
			echo esc_html( sprintf( __( 'Events: %s', 'eventorganiser' ), eo_get_event_archive_date( $date_format ) ) );
		} else {
			esc_html_e( 'Events', 'eventorganiser' );
		}
		// phpcs:enable
		?>
		</h1>
	</header>

	<?php eo_get_template_part( 'eo-loop-events' ); // Lists the events. ?>

</div><!-- #primary -->
