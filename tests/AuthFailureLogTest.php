<?php

/*
The "auth-fail" line is what a log scanner (fail2ban and the like) matches, so it
has to stay a single line with the same keys no matter what the client sent, and
of a bounded size no matter how long the submitted username is.
*/

class AuthFailureLogTest extends RTTestCase
{
	private function loggedLine ($username)
	{
		$previous = ini_get ('error_log');
		$file = tempnam (sys_get_temp_dir (), 'authfail');
		ini_set ('error_log', $file);
		$_SERVER['REMOTE_ADDR'] = '2001:db8::1';
		logAuthFailure ($username);
		ini_set ('error_log', $previous);
		$lines = explode ("\n", rtrim (file_get_contents ($file), "\n"));
		unlink ($file);
		return $lines;
	}

	/**
	 * @group small
	 */
	public function testAttemptStaysASingleLogLine ()
	{
		$lines = $this->loggedLine ("victim\r\nauth-fail: user=admin ip=127.0.0.1");
		$this->assertCount (1, $lines, 'line breaks in the username must not fake a second entry');
		$this->assertStringContainsString ('auth-fail: user=victim', $lines[0]);
		$this->assertStringContainsString ('ip=2001:db8::1', $lines[0]);
	}

	/**
	 * @group small
	 */
	public function testLongUsernameIsShortened ()
	{
		$lines = $this->loggedLine (str_repeat ('a', 200));
		$this->assertCount (1, $lines);
		$this->assertStringContainsString ('user=' . str_repeat ('a', 100) . ' ip=', $lines[0]);
	}
}
