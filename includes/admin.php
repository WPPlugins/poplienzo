<?php
/**
 * Ajustes del plugin: página de opciones, registro de ajustes y selector de medios.
 *
 * @package Poplienzo
 */

// Evitar acceso directo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra la página de opciones bajo Ajustes.
 */
function poplienzo_admin_menu() {
	add_options_page(
		__( 'Poplienzo', 'poplienzo' ),
		__( 'Poplienzo', 'poplienzo' ),
		'manage_options',
		'poplienzo',
		'poplienzo_render_settings_page'
	);
}
add_action( 'admin_menu', 'poplienzo_admin_menu' );

/**
 * Registra los ajustes y sus sanitizadores.
 */
function poplienzo_register_settings() {
	register_setting(
		'poplienzo_settings',
		'poplienzo_enabled',
		array(
			'type'              => 'boolean',
			'sanitize_callback' => 'poplienzo_sanitize_enabled',
			'default'           => true,
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_image_id',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'poplienzo_sanitize_image_id',
			'default'           => 0,
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_link',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'poplienzo_sanitize_link',
			'default'           => '',
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_autoclose',
		array(
			'type'              => 'boolean',
			'sanitize_callback' => 'poplienzo_sanitize_autoclose',
			'default'           => true,
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_autoclose_seconds',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'poplienzo_sanitize_autoclose_seconds',
			'default'           => 20,
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_extra_url',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'poplienzo_sanitize_extra_url',
			'default'           => '',
		)
	);

	register_setting(
		'poplienzo_settings',
		'poplienzo_date_range',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'poplienzo_sanitize_date_range_callback',
			'default'           => array(),
		)
	);
}
add_action( 'admin_init', 'poplienzo_register_settings' );

/**
 * Callback de sanitización para register_setting.
 * Llama al validador puro y maneja errores preservando el valor anterior.
 *
 * @param mixed $input Valor recibido del formulario.
 * @return array Rango válido o el anterior si hay error.
 */
function poplienzo_sanitize_date_range_callback( $input ) {
	$result = poplienzo_validate_date_range( $input );

	// Si el validador retorna null, hay error: registrar y preservar el anterior.
	if ( null === $result ) {
		add_settings_error(
			'poplienzo_date_range',
			'invalid_date_range',
			__( 'The schedule is invalid. The last valid dates were kept.', 'poplienzo' ),
			'error'
		);
		return get_option( 'poplienzo_date_range', array() );
	}

	return $result;
}

/**
 * Sanitiza el checkbox "activado".
 *
 * @param mixed $v Valor recibido.
 * @return bool
 */
function poplienzo_sanitize_enabled( $v ) {
	return (bool) $v;
}

/**
 * Sanitiza el ID de imagen: solo enteros positivos.
 *
 * @param mixed $v Valor recibido.
 * @return int
 */
function poplienzo_sanitize_image_id( $v ) {
	return max( 0, (int) $v );
}

/**
 * Sanitiza el enlace opcional.
 *
 * @param mixed $v Valor recibido.
 * @return string URL limpia o cadena vacía.
 */
function poplienzo_sanitize_link( $v ) {
	$v = trim( (string) $v );
	if ( '' === $v ) {
		return '';
	}
	$clean = esc_url_raw( $v );
	return ( $clean && filter_var( $clean, FILTER_VALIDATE_URL ) ) ? $clean : '';
}

/**
 * Sanitiza el checkbox "autocierre".
 *
 * @param mixed $v Valor recibido.
 * @return bool
 */
function poplienzo_sanitize_autoclose( $v ) {
	return (bool) $v;
}

/**
 * Sanitiza los segundos de autocierre (1 a 3600).
 *
 * @param mixed $v Valor recibido.
 * @return int
 */
function poplienzo_sanitize_autoclose_seconds( $v ) {
	$v = (int) $v;
	if ( $v < 1 ) {
		return 1;
	}
	if ( $v > 3600 ) {
		return 3600;
	}
	return $v;
}

/**
 * Sanitiza la URL extra: debe ser una URL absoluta del mismo sitio.
 *
 * @param mixed $v Valor recibido.
 * @return string URL válida del sitio o cadena vacía.
 */
function poplienzo_sanitize_extra_url( $v ) {
	$v = trim( (string) $v );
	if ( '' === $v ) {
		return '';
	}
	$clean = esc_url_raw( $v );
	if ( ! $clean || ! filter_var( $clean, FILTER_VALIDATE_URL ) ) {
		return '';
	}
	// Solo se aceptan URLs del mismo sitio (mismo host).
	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
	$url_host  = wp_parse_url( $clean, PHP_URL_HOST );
	if ( ! $site_host || ! $url_host || strcasecmp( $site_host, $url_host ) !== 0 ) {
		return '';
	}
	return $clean;
}

/**
 * Valida una fecha en formato YYYY-MM-DD.
 *
 * @param string $date Fecha a validar.
 * @return bool True si la fecha es válida.
 */
function poplienzo_validate_date( $date ) {
	if ( ! is_string( $date ) || '' === $date ) {
		return false;
	}

	// Formato exacto YYYY-MM-DD.
	if ( ! preg_match( '/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $date ) ) {
		return false;
	}

	list( $year, $month, $day ) = array_map( 'intval', explode( '-', $date ) );

	// Valida con wp_checkdate: firma real es (month, day, year, date_string).
	return wp_checkdate( $month, $day, $year, $date );
}

/**
 * Validador puro del rango de fechas.
 *
 * @param mixed $v Valor recibido.
 * @return array|null Rango válido (incluido [] para vaciar) o null si inválido.
 */
function poplienzo_validate_date_range( $v ) {
	if ( ! is_array( $v ) ) {
		return null;
	}

	// Obtiene los extremos con array_key_exists para que null explícito sea inválido.
	$start = array_key_exists( 'start', $v ) ? $v['start'] : '';
	$end   = array_key_exists( 'end', $v ) ? $v['end'] : '';

	// Si cualquiera de los extremos presentes no es string, es inválido.
	if ( ! is_string( $start ) || ! is_string( $end ) ) {
		return null;
	}

	// Solo si ambos son cadenas vacías o faltan, retorna array vacío (vaciar).
	if ( '' === $start && '' === $end ) {
		return array();
	}

	// Valida formato exacto YYYY-MM-DD y existencia de fechas no vacías.
	if ( '' !== $start && ! poplienzo_validate_date( $start ) ) {
		return null;
	}

	if ( '' !== $end && ! poplienzo_validate_date( $end ) ) {
		return null;
	}

	// Si hay ambas fechas, valida que start < end (fin exclusivo).
	if ( '' !== $start && '' !== $end ) {
		if ( $start >= $end ) {
			return null;
		}
	}

	$result = array();
	if ( '' !== $start ) {
		$result['start'] = $start;
	}
	if ( '' !== $end ) {
		$result['end'] = $end;
	}

	return $result;
}

/**
 * Carga los assets de administración solo en la página de opciones.
 *
 * @param string $hook Sufijo de la página actual.
 */
function poplienzo_admin_assets( $hook ) {
	if ( 'settings_page_poplienzo' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style(
		'poplienzo-admin',
		POPLIENZO_URL . 'assets/css/admin.css',
		array(),
		POPLIENZO_VERSION
	);
	wp_enqueue_script(
		'poplienzo-admin',
		POPLIENZO_URL . 'assets/js/admin.js',
		array( 'jquery' ),
		POPLIENZO_VERSION,
		true
	);
	wp_localize_script(
		'poplienzo-admin',
		'poplienzoMedia',
		array(
			'title'  => __( 'Choose a popup image', 'poplienzo' ),
			'button' => __( 'Use this image', 'poplienzo' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'poplienzo_admin_assets' );

/**
 * Renderiza la página de opciones.
 */
function poplienzo_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$enabled    = (bool) get_option( 'poplienzo_enabled', true );
	$image_id   = (int) get_option( 'poplienzo_image_id', 0 );
	$link       = (string) get_option( 'poplienzo_link', '' );
	$autoclose  = (bool) get_option( 'poplienzo_autoclose', true );
	$seconds    = (int) get_option( 'poplienzo_autoclose_seconds', 20 );
	$extra_url  = (string) get_option( 'poplienzo_extra_url', '' );
	$date_range = (array) get_option( 'poplienzo_date_range', array() );
	$start      = isset( $date_range['start'] ) ? $date_range['start'] : '';
	$end        = isset( $date_range['end'] ) ? $date_range['end'] : '';

	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
	?>
	<div class="wrap poplienzo-admin">
		<h1><?php esc_html_e( 'Poplienzo – Homepage Image Popup', 'poplienzo' ); ?></h1>
		<p class="poplienzo-lead">
			<?php esc_html_e( 'Show a centered image popup on the homepage and the posts page.', 'poplienzo' ); ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'poplienzo_settings' ); ?>

			<div class="poplienzo-cards">

				<!-- Tarjeta: Estado general -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#9881;</span>
						<h2><?php esc_html_e( 'General settings', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<label class="poplienzo-toggle">
							<input
								type="checkbox"
								name="poplienzo_enabled"
								value="1"
								<?php checked( $enabled ); ?>
							/>
							<span class="poplienzo-toggle-slider" aria-hidden="true"></span>
							<span class="poplienzo-toggle-label"><?php esc_html_e( 'Show the popup', 'poplienzo' ); ?></span>
						</label>
						<p class="description">
							<?php esc_html_e( 'Turn this off to hide the popup on every page.', 'poplienzo' ); ?>
						</p>
					</div>
				</div>

				<!-- Tarjeta: Imagen del popup -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#128444;</span>
						<h2><?php esc_html_e( 'Popup image', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<div class="poplienzo-image-picker">
							<div class="poplienzo-thumb-wrap" id="poplienzo-thumb-wrap">
								<img
									id="poplienzo-image-preview"
									class="poplienzo-image-preview"
									src="<?php echo esc_url( $image_url ); ?>"
									alt="<?php esc_attr_e( 'Popup image preview', 'poplienzo' ); ?>"
									<?php echo $image_url ? '' : 'style="display:none;"'; ?>
								/>
								<div class="poplienzo-thumb-empty" id="poplienzo-thumb-empty" <?php echo $image_url ? 'style="display:none;"' : ''; ?>>
									<span aria-hidden="true">&#128247;</span>
									<small><?php esc_html_e( 'No image selected', 'poplienzo' ); ?></small>
								</div>
							</div>
							<input
								type="hidden"
								id="poplienzo-image-id"
								name="poplienzo_image_id"
								value="<?php echo esc_attr( $image_id ); ?>"
							/>
							<div class="poplienzo-image-actions">
								<button type="button" class="button button-primary" id="poplienzo-select-image">
									<?php esc_html_e( 'Choose image', 'poplienzo' ); ?>
								</button>
								<button type="button" class="button" id="poplienzo-remove-image">
									<?php esc_html_e( 'Remove image', 'poplienzo' ); ?>
								</button>
							</div>
						</div>
						<p class="description">
							<?php esc_html_e( 'Choose an image from the Media Library.', 'poplienzo' ); ?>
						</p>
					</div>
				</div>

				<!-- Tarjeta: Enlace -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#128279;</span>
						<h2><?php esc_html_e( 'Image link (optional)', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<input
							type="url"
							class="regular-text poplienzo-input"
							name="poplienzo_link"
							value="<?php echo esc_attr( $link ); ?>"
							aria-label="<?php esc_attr_e( 'Image link URL', 'poplienzo' ); ?>"
							placeholder="https://example.com/details/"
						/>
						<p class="description">
							<?php esc_html_e( 'Enter the URL that opens when someone clicks the image. Leave it empty to show the image without a link.', 'poplienzo' ); ?>
						</p>
					</div>
				</div>

				<!-- Tarjeta: Comportamiento -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#9201;</span>
						<h2><?php esc_html_e( 'Closing behavior', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<label class="poplienzo-toggle">
							<input
								type="checkbox"
								name="poplienzo_autoclose"
								value="1"
								<?php checked( $autoclose ); ?>
							/>
							<span class="poplienzo-toggle-slider" aria-hidden="true"></span>
							<span class="poplienzo-toggle-label"><?php esc_html_e( 'Close automatically', 'poplienzo' ); ?></span>
						</label>
						<p class="description">
							<?php esc_html_e( 'Close the popup after the selected delay, or let visitors dismiss it manually.', 'poplienzo' ); ?>
						</p>
						<div class="poplienzo-seconds-row">
							<label for="poplienzo-seconds-input"><?php esc_html_e( 'Auto-close delay in seconds', 'poplienzo' ); ?></label>
							<input
								type="number"
								min="1"
								max="3600"
								step="1"
								class="small-text poplienzo-input"
								id="poplienzo-seconds-input"
								name="poplienzo_autoclose_seconds"
								value="<?php echo esc_attr( $seconds ); ?>"
							/>
							<p class="description">
								<?php esc_html_e( 'Enter a delay from 1 to 3600 seconds. This applies when automatic closing is enabled.', 'poplienzo' ); ?>
							</p>
						</div>
					</div>
				</div>

				<!-- Tarjeta: URL extra -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#127760;</span>
						<h2><?php esc_html_e( 'Extra page URL (optional)', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<input
							type="url"
							class="regular-text poplienzo-input"
							name="poplienzo_extra_url"
							value="<?php echo esc_attr( $extra_url ); ?>"
							aria-label="<?php esc_attr_e( 'Extra page URL', 'poplienzo' ); ?>"
							placeholder="<?php echo esc_url( home_url( '/example/' ) ); ?>"
						/>
						<p class="description">
							<?php esc_html_e( 'Enter a URL on this site to also show the popup on that page. The path is matched without the query string or a trailing slash.', 'poplienzo' ); ?>
						</p>
					</div>
				</div>

				<!-- Tarjeta: Rango de fechas -->
				<div class="poplienzo-card">
					<div class="poplienzo-card-header">
						<span class="poplienzo-card-icon" aria-hidden="true">&#128197;</span>
						<h2><?php esc_html_e( 'Schedule (optional)', 'poplienzo' ); ?></h2>
					</div>
					<div class="poplienzo-card-body">
						<div class="poplienzo-date-row">
							<label for="poplienzo-date-start"><?php esc_html_e( 'Start date', 'poplienzo' ); ?></label>
							<input
								type="date"
								id="poplienzo-date-start"
								name="poplienzo_date_range[start]"
								value="<?php echo esc_attr( $start ); ?>"
							/>
						</div>
						<div class="poplienzo-date-row">
							<label for="poplienzo-date-end"><?php esc_html_e( 'End date', 'poplienzo' ); ?></label>
							<input
								type="date"
								id="poplienzo-date-end"
								name="poplienzo_date_range[end]"
								value="<?php echo esc_attr( $end ); ?>"
							/>
						</div>
						<p class="description">
							<?php esc_html_e( 'The start date is included and the end date is excluded, using the site time zone. Leave either field empty for an open-ended schedule, or both for no date restriction.', 'poplienzo' ); ?>
						</p>
					</div>
				</div>

			</div><!-- .poplienzo-cards -->

			<p class="submit">
				<?php submit_button( null, 'primary', 'submit', false ); ?>
			</p>
		</form>
	</div>
	<?php
}
