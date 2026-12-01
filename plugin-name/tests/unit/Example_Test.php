<?php

declare( strict_types = 1 );

namespace VendorName\PluginName\Tests\Unit;

use Brain\Monkey;
use Brain\Monkey\Functions;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

/**
 * Example Brain Monkey unit test.
 *
 * Replace this with tests for your own plugin code. This example only proves
 * Brain Monkey can stub WordPress functions (here: __()) without loading WP
 * or any plugin classes — safe to keep or delete when you remove Example_Class.
 *
 * @since 1.0.0
 */
class Example_Test extends TestCase {

	use MockeryPHPUnitIntegration;

	/**
	 * Set up before each test.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
	}

	/**
	 * Tear down after each test.
	 *
	 * @return void
	 */
	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * WordPress functions can be stubbed for isolated unit tests.
	 *
	 * @return void
	 */
	public function test_wordpress_function_can_be_stubbed(): void {
		Functions\when( '__' )->justReturn( 'translated' );

		$this->assertSame( 'translated', __( 'Example string.', 'plugin-name' ) );
	}
}
