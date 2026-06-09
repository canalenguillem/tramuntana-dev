<?php
/**
 * Tramuntana Theme — functions.php
 */

defined( 'ABSPATH' ) || exit;

/* ----------------------------------------------------------------
   1. SOPORTE DEL TEMA
   ---------------------------------------------------------------- */
function tramuntana_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption', 'script', 'style' ] );
	add_theme_support( 'custom-logo' );

	register_nav_menus( [
		'primary' => __( 'Menú principal', 'tramuntana' ),
	] );
}
add_action( 'after_setup_theme', 'tramuntana_setup' );

function tramuntana_nav_fallback() {
	echo '<ul id="nav-links" class="nav-links" role="list">';
	echo '<li><a href="#servicios">Servicios</a></li>';
	echo '<li><a href="#casos">Casos de uso</a></li>';
	echo '<li><a href="#proceso">Proceso</a></li>';
	echo '<li><a href="#contacto" class="btn btn-primary nav-cta">Cuéntanos tu problema</a></li>';
	echo '</ul>';
}

/* ----------------------------------------------------------------
   2. ENQUEUE — estilos y scripts
   ---------------------------------------------------------------- */
function tramuntana_assets() {
	// Google Fonts: Syne (display) + DM Sans (body)
	wp_enqueue_style(
		'tramuntana-fonts',
		'https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap',
		[],
		null
	);

	// Hoja de estilos principal (style.css del tema)
	wp_enqueue_style(
		'tramuntana-style',
		get_stylesheet_uri(),
		[ 'tramuntana-fonts' ],
		wp_get_theme()->get( 'Version' )
	);

	// JS principal
	wp_enqueue_script(
		'tramuntana-main',
		get_template_directory_uri() . '/assets/js/main.js',
		[],
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tramuntana_assets' );

/* ----------------------------------------------------------------
   3. CONTACTO — endpoint AJAX sencillo
   ---------------------------------------------------------------- */
function tramuntana_handle_contact() {
	check_ajax_referer( 'tramuntana_contact', 'nonce' );

	$name    = sanitize_text_field( $_POST['name']    ?? '' );
	$email   = sanitize_email(      $_POST['email']   ?? '' );
	$message = sanitize_textarea_field( $_POST['message'] ?? '' );

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_send_json_error( [ 'message' => 'Datos incompletos.' ] );
	}

	$to      = get_option( 'admin_email' );
	$subject = "Contacto web — {$name}";
	$body    = "Nombre: {$name}\nEmail: {$email}\n\nMensaje:\n{$message}";
	$headers = [ "Reply-To: {$name} <{$email}>" ];

	// Hook para plugins — se ejecuta antes del email para garantizar que el lead se guarda
	do_action( 'tramuntana_contact_submitted', $name, $email, $message );

	// El email es opcional: si falla (p.ej. sin SMTP configurado) respondemos éxito igualmente
	// porque el lead ya está guardado en BD por el plugin tramuntana-leads.
	wp_mail( $to, $subject, $body, $headers );

	wp_send_json_success( [ 'message' => '¡Mensaje recibido! Te respondemos pronto.' ] );
}
add_action( 'wp_ajax_tramuntana_contact',        'tramuntana_handle_contact' );
add_action( 'wp_ajax_nopriv_tramuntana_contact', 'tramuntana_handle_contact' );

/* ----------------------------------------------------------------
   4. FAVICON
   ---------------------------------------------------------------- */
function tramuntana_favicon() {
	$uri = get_template_directory_uri() . '/assets/img';
	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $uri . '/favicon.svg' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $uri . '/favicon-32.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $uri . '/favicon-180.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'tramuntana_favicon', 1 );

/* ----------------------------------------------------------------
   5. Pasar datos al JS
   ---------------------------------------------------------------- */
function tramuntana_js_data() {
	wp_localize_script( 'tramuntana-main', 'TramuntanaData', [
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'tramuntana_contact' ),
	] );
}
add_action( 'wp_enqueue_scripts', 'tramuntana_js_data', 20 );
