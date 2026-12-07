<?php
if ( ! defined( 'PROJECT' ) ) {
	define( 'PROJECT', __DIR__ . '/../includes/' );
}

if ( ! defined( 'WP_MOCK_INCLUDE_DIR' ) ) {
	define( 'WP_MOCK_INCLUDE_DIR', PROJECT );
}

if ( ! defined( 'ND_TEAM_DIR' ) ) {
	define( 'ND_TEAM_DIR', __DIR__ . '/' );
}

// Place any additional bootstrapping requirements here for PHP Unit.
if ( ! defined( 'WP_LANG_DIR' ) ) {
	define( 'WP_LANG_DIR', 'lang_dir' );
}
if ( ! defined( 'ND_TEAM_PATH' ) ) {
	define( 'ND_TEAM_PATH', 'path' );
}
if ( ! defined( 'ND_TEAM_URL' ) ) {
	define( 'ND_TEAM_URL', 'https://example.test/wp-content/plugins/nd-team/' );
}
if ( ! defined( 'ND_TEAM_VERSION' ) ) {
	define( 'ND_TEAM_VERSION', '0.1.0' );
}

if ( ! file_exists( __DIR__ . '/../vendor/autoload.php' ) ) {
	throw new \RuntimeException(
		'ERROR' . PHP_EOL . PHP_EOL .
		'You must use Composer to install the test suite\'s dependencies!' . PHP_EOL
	);
}

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		public $code;
		public $message;
		public $data;

		public function __construct( $code = '', $message = '', $data = '' ) {
			$this->code    = $code;
			$this->message = $message;
			$this->data    = $data;
		}

		public function get_error_code() {
			return $this->code;
		}

		public function get_error_message() {
			return $this->message;
		}
	}
}

require_once __DIR__ . '/../vendor/antecedent/patchwork/Patchwork.php';
require_once __DIR__ . '/../vendor/autoload.php';

WP_Mock::setUsePatchwork( true );
WP_Mock::bootstrap();
