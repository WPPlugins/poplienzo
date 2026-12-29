<?php
/**
 * Frontend del plugin: inyección del popup en wp_footer.
 *
 * @package Poplienzo
 */

// Evitar acceso directo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decide si el popup debe mostrarse en la petición actual.
 *
 * Reglas:
 * - El popup debe estar activado.
 * - Debe haber una imagen configurada.
 * - Si hay un rango de fechas válido, debe incluir la fecha actual.
 * - Por defecto se muestra en la portada (is_front_page || is_home).
 * - Si hay una URL extra válida del mismo sitio, se muestra en la portada
 *   y solo en esa URL exacta.
 *
 * @return bool
 */
function poplienzo_should_show() {
	if ( ! get_option( 'poplienzo_enabled', true ) ) {
		return false;
	}

	$image_id = (int) get_option( 'poplienzo_image_id', 0 );
	if ( ! $image_id || ! wp_get_attachment_image_url( $image_id, 'full' ) ) {
		return false;
	}

	// Verifica rango de fechas si está configurado.
	$date_range = get_option( 'poplienzo_date_range', array() );

	// Si el valor almacenado es null o escalar, rango inválido.
	if ( null === $date_range || ! is_array( $date_range ) ) {
		return false;
	}

	if ( ! empty( $date_range ) ) {
		$start = array_key_exists( 'start', $date_range ) ? $date_range['start'] : '';
		$end   = array_key_exists( 'end', $date_range ) ? $date_range['end'] : '';

		// Si los extremos no son escalares, rango inválido.
		if ( ! is_scalar( $start ) || ! is_scalar( $end ) ) {
			return false;
		}

		// Si hay valor no vacío, debe ser string.
		if ( '' !== $start && ! is_string( $start ) ) {
			return false;
		}
		if ( '' !== $end && ! is_string( $end ) ) {
			return false;
		}

		$start = (string) $start;
		$end   = (string) $end;

		// Si el rango es inválido (formato o fechas imposibles), no mostrar.
		if ( ( '' !== $start && ! poplienzo_validate_date( $start ) ) ||
		     ( '' !== $end && ! poplienzo_validate_date( $end ) ) ) {
			return false;
		}

		// Si hay ambas fechas, valida orden (start < end).
		if ( '' !== $start && '' !== $end && $start >= $end ) {
			return false;
		}

		$today = current_datetime()->format( 'Y-m-d' );

		// Si hay start, debe ser <= hoy.
		if ( '' !== $start && $start > $today ) {
			return false;
		}

		// Si hay end, debe ser > hoy (fin exclusivo).
		if ( '' !== $end && $end <= $today ) {
			return false;
		}
	}

	$extra_url = (string) get_option( 'poplienzo_extra_url', '' );

	// Portada: válida tanto si es página estática como lista de últimas entradas.
	$is_front = is_front_page() || is_home();

	if ( '' === $extra_url ) {
		return $is_front;
	}

	// Con URL extra: portada o esa URL exacta.
	if ( $is_front ) {
		return true;
	}

	$current_url = home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	// Normaliza comparando la ruta (sin query string) para evitar falsos negativos por trailing slash.
	$current_path = wp_parse_url( $current_url, PHP_URL_PATH );
	$extra_path   = wp_parse_url( $extra_url, PHP_URL_PATH );

	if ( ! $current_path || ! $extra_path ) {
		return false;
	}

	// Compara rutas normalizadas (sin barra final).
	$current_norm = rtrim( $current_path, '/' );
	$extra_norm   = rtrim( $extra_path, '/' );

	return ( $current_norm === $extra_norm );
}

/**
 * Inyecta el popup en el footer si corresponde.
 */
function poplienzo_render() {
	if ( ! poplienzo_should_show() ) {
		return;
	}

	$image_id  = (int) get_option( 'poplienzo_image_id', 0 );
	$image_url = wp_get_attachment_image_url( $image_id, 'full' );
	$alt       = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
	$alt       = ( $alt && is_string( $alt ) ) ? $alt : __( 'Announcement', 'poplienzo' );

	$link      = (string) get_option( 'poplienzo_link', '' );
	$autoclose = (bool) get_option( 'poplienzo_autoclose', true );
	$seconds   = (int) get_option( 'poplienzo_autoclose_seconds', 20 );

	wp_enqueue_style(
		'poplienzo',
		POPLIENZO_URL . 'assets/css/popup.css',
		array(),
		POPLIENZO_VERSION
	);

	wp_enqueue_script(
		'poplienzo',
		POPLIENZO_URL . 'assets/js/popup.js',
		array(),
		POPLIENZO_VERSION,
		true
	);

	$config = array(
		'autoclose' => $autoclose,
		'seconds'   => $seconds,
	);
	wp_add_inline_script( 'poplienzo', 'var poplienzoConfig = ' . wp_json_encode( $config ) . ';', 'before' );
	?>
	<div class="pp-overlay" id="ppOverlay" aria-hidden="true">
		<div class="pp-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Announcement', 'poplienzo' ); ?>">
			<button type="button" class="pp-close" id="ppClose" aria-label="<?php esc_attr_e( 'Close popup', 'poplienzo' ); ?>">&times;</button>
			<?php if ( $link ) : ?>
				<a class="pp-link" href="<?php echo esc_url( $link ); ?>" target="_self" rel="noopener noreferrer">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" />
				</a>
			<?php else : ?>
				<img class="pp-image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" />
			<?php endif; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'poplienzo_render' );
