<?php

/*
An uncaught exception is reported to whoever triggered it, who may not be
authenticated at all, so the message, the backtrace (which carries the arguments
of every function on the way) and the request dump may only appear when the
administrator has asked for them through debug_mode.
*/

class ExceptionOutputTest extends RTTestCase
{
	public function tearDown () : void
	{
		unset ($_SERVER['REQUEST_METHOD'], $GLOBALS['debug_mode'], $_GET);
		parent::tearDown ();
	}

	private function render ($e, $printer)
	{
		$_SERVER['REQUEST_METHOD'] = 'GET';
		$_GET = array ('op' => 'plain-text-password');
		ob_start();
		$printer ($e);
		return ob_get_clean();
	}

	/**
	 * @group small
	 */
	public function testAnonymousRequestGetsNoDetails ()
	{
		$GLOBALS['debug_mode'] = FALSE;
		foreach (array (
			array (new RackTablesError ('SELECT secret_column FROM Config', RackTablesError::INTERNAL), 'printGenericException'),
			array (new PDOException ("SQLSTATE[42000]: syntax error near 'secret_table'"), 'printPDOException'),
		) as $case) {
			$out = $this->render ($case[0], $case[1]);
			$this->assertStringNotContainsString ('plain-text-password', $out);
			$this->assertStringNotContainsString ('secret_column', $out);
			$this->assertStringNotContainsString ('secret_table', $out);
		}
	}

	/**
	 * @group small
	 */
	public function testDebugRequestGetsDetails ()
	{
		$GLOBALS['debug_mode'] = TRUE;
		$out = $this->render (
			new RackTablesError ('SELECT secret_column FROM Config', RackTablesError::INTERNAL),
			'printGenericException'
		);
		$this->assertStringContainsString ('SELECT secret_column FROM Config', $out);
	}
}
