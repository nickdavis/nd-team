<?php
namespace NickDavis\Team\Core;

/**
 * Tests for core plugin routines.
 */

use WP_Mock\Tools\TestCase;

class Core_Tests extends TestCase {

	protected $testFiles = [
		'functions/core.php',
	];

	/**
	 * Test load method.
	 */
	public function test_setup() {
		// Setup
		\WP_Mock::expectActionAdded( 'init', 'NickDavis\Team\Core\i18n' );
		\WP_Mock::expectActionAdded( 'init', 'NickDavis\Team\Core\init' );
		\WP_Mock::expectActionAdded( 'after_setup_theme', 'NickDavis\Team\Core\load_carbon_fields' );
		\WP_Mock::expectActionNotAdded( 'wp_enqueue_scripts', 'NickDavis\Team\Core\scripts' );
		\WP_Mock::expectActionNotAdded( 'wp_enqueue_scripts', 'NickDavis\Team\Core\styles' );
		\WP_Mock::expectActionNotAdded( 'admin_enqueue_scripts', 'NickDavis\Team\Core\admin_scripts' );
		\WP_Mock::expectActionNotAdded( 'admin_enqueue_scripts', 'NickDavis\Team\Core\admin_styles' );
		\WP_Mock::expectFilterNotAdded( 'mce_css', 'NickDavis\Team\Core\mce_css' );
		\WP_Mock::expectAction( 'nd_team_loaded' );

		// Act
		setup();

		// Verify
		$this->assertConditionsMet();
	}

	/**
	 * Test internationalization integration.
	 */
	public function test_i18n() {
		// Setup
		\WP_Mock::userFunction( 'get_locale', array(
			'times'  => 1,
			'args'   => array(),
			'return' => 'en_US',
		) );
		\WP_Mock::onFilter( 'plugin_locale' )->with( 'en_US', 'nd-team' )->reply( 'en_US' );
		\WP_Mock::userFunction( 'load_textdomain', array(
			'times' => 1,
			'args'  => array( 'nd-team', 'lang_dir/nd-team/nd-team-en_US.mo' ),
		) );
		\WP_Mock::userFunction( 'plugin_basename', array(
			'times'  => 1,
			'args'   => array( 'path' ),
			'return' => 'path',
		) );
		\WP_Mock::userFunction( 'load_plugin_textdomain', array(
			'times' => 1,
			'args'  => array( 'nd-team', false, 'path/languages/' ),
		) );

		// Act
		i18n();

		// Verify
		$this->assertConditionsMet();
	}

	/**
	 * Test initialization method.
	 */
	public function test_init() {
		// Setup
		\WP_Mock::expectAction( 'nd_team_init' );
		\WP_Mock::expectActionAdded(
			'init',
			array( \WP_Mock\Functions::type( \NickDavis\Team\TeamMember::class ), 'register_cpt' ),
			11
		);

		// Act
		init();

		// Verify
		$this->assertConditionsMet();
	}

	/**
	 * Test activation routine.
	 */
	public function test_activate() {
		// Setup
		\WP_Mock::expectAction( 'nd_team_init' );
		\WP_Mock::expectActionAdded(
			'init',
			array( \WP_Mock\Functions::type( \NickDavis\Team\TeamMember::class ), 'register_cpt' ),
			11
		);
		\WP_Mock::userFunction( 'flush_rewrite_rules', array(
			'times' => 1,
		) );

		// Act
		activate();

		// Verify
		$this->assertConditionsMet();
	}

	/**
	 * Test deactivation routine.
	 */
	public function test_deactivate() {
		// Act
		$result = deactivate();

		// Verify
		$this->assertNull( $result );
	}

	/**
	 * Test script_url() valid and invalid contexts.
	 */
	public function test_script_url() {
		$this->assertSame(
			ND_TEAM_URL . 'dist/js/frontend.min.js',
			script_url( 'frontend', 'frontend' )
		);

		$error = script_url( 'frontend', 'invalid' );
		$this->assertInstanceOf( \WP_Error::class, $error );
		$this->assertSame( 'invalid_enqueue_context', $error->get_error_code() );
	}

	/**
	 * Test style_url() valid and invalid contexts.
	 */
	public function test_style_url() {
		$this->assertSame(
			ND_TEAM_URL . 'dist/css/style.min.css',
			style_url( 'style', 'frontend' )
		);

		$error = style_url( 'style', 'invalid' );
		$this->assertInstanceOf( \WP_Error::class, $error );
		$this->assertSame( 'invalid_enqueue_context', $error->get_error_code() );
	}
}
