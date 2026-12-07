<?php
namespace NickDavis\Team;

use WP_Mock\Tools\TestCase;

class TeamMember_Tests extends TestCase {

	/**
	 * Test register() hooks register_cpt() on init with priority 11.
	 */
	public function test_register_hooks_cpt() {
		$team_member = new TeamMember();

		\WP_Mock::expectActionAdded( 'init', array( $team_member, 'register_cpt' ), 11 );

		$team_member->register();

		$this->assertConditionsMet();
	}

	/**
	 * Test register_fields() hooks register_details_fields() on carbon_fields_register_fields.
	 */
	public function test_register_fields_hooks_carbon_fields() {
		$team_member = new TeamMember();

		\WP_Mock::expectActionAdded( 'carbon_fields_register_fields', array( $team_member, 'register_details_fields' ) );

		$team_member->register_fields();

		$this->assertConditionsMet();
	}

	/**
	 * Test register_cpt() invokes extended-cpts and registers the nd-team post type.
	 */
	public function test_register_cpt() {
		$team_member = new TeamMember();
		$captured    = array();

		\WP_Mock::userFunction( 'did_action', array(
			'times'  => 1,
			'args'   => array( 'init' ),
			'return' => 1,
		) );
		\WP_Mock::userFunction( 'is_admin', array(
			'return' => false,
		) );
		\WP_Mock::userFunction( 'get_post_type_object', array(
			'times'  => 1,
			'args'   => array( 'nd-team' ),
			'return' => null,
		) );
		\WP_Mock::userFunction( 'get_taxonomies', array(
			'times'  => 1,
			'return' => array(),
		) );
		\WP_Mock::userFunction( 'register_post_type', array(
			'times'  => 1,
			'return' => function ( $post_type, $args ) use ( &$captured ) {
				$captured = array(
					'post_type' => $post_type,
					'args'      => $args,
				);

				return (object) array( 'name' => $post_type );
			},
		) );
		\WP_Mock::userFunction( 'is_wp_error', array(
			'times'  => 1,
			'return' => false,
		) );

		$team_member->register_cpt();

		$this->assertSame( 'nd-team', $captured['post_type'] );
		$this->assertFalse( $captured['args']['publicly_queryable'] );
		$this->assertSame( array( 'title', 'thumbnail' ), $captured['args']['supports'] );
		$this->assertSame( 'dashicons-businessman', $captured['args']['menu_icon'] );
		$this->assertSame( 'Team', $captured['args']['labels']['menu_name'] );
		$this->assertSame( 'Team Member', $captured['args']['labels']['singular_name'] );
		$this->assertSame( 'Team Members', $captured['args']['labels']['name'] );
		$this->assertSame( 'team', $captured['args']['rewrite']['slug'] );
		$this->assertConditionsMet();
	}
}
