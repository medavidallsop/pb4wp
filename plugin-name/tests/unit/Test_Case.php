<?php

declare( strict_types = 1 );

namespace VendorName\PluginName\Tests\Unit;

use Brain\Monkey;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase as PHPUnit_Test_Case;

/**
 * Base test case with Brain Monkey setup.
 *
 * @since 1.0.0
 */
abstract class Test_Case extends PHPUnit_Test_Case {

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
}
