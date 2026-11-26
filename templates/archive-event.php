<?php
/**
 * @package snow-monkey-event-organiser-support
 * @author inc2734
 * @license GPL-2.0+
 */

use Framework\Controller\Controller;

$default_layout = get_theme_mod( 'archive-post-layout' );

$layout = get_theme_mod( 'archive-event-layout' );
$layout = $layout ? $layout : $default_layout;

Controller::layout( $layout );

$archive_view = get_theme_mod( 'event-archive-view' );
if ( ! $archive_view && is_tax( array( 'event-category', 'event-tag', 'event-venue' ) ) ) {
	Controller::render( 'taxonomy', get_queried_object()->taxonomy );
} elseif ( have_posts() ) {
	Controller::render( 'archive', $archive_view ? $archive_view : 'event' );
} else {
	Controller::render( 'none' );
}
