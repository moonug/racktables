<?php

/*
The fork is versioned as "upstream.patch" (0.22.1.1 is our work on top of
upstream 0.22.1). CI only runs the "small" group, so the upgrade path of the
fork version is asserted here instead of relying on the "large" UpgradeTest.
*/

require_once '../wwwroot/inc/upgrade.php';

class DBUpgradePathTest extends RTTestCase
{
	/**
	 * @group small
	 */
	public function testForkVersionIsReachableFromUpstream ()
	{
		$this->assertSame (array ('0.22.1.1'), getDBUpgradePath ('0.22.1', CODE_VERSION));
		$this->assertNotEmpty (getUpgradeBatch ('0.22.1.1'));
		$this->assertSame (array (), getDBUpgradePath (CODE_VERSION, CODE_VERSION));
	}

	/**
	 * @group small
	 */
	public function testObsoleteForkVersionHasNoPath ()
	{
		// A database left at the fork's old 0.22.2 needs "UPDATE Config SET
		// varvalue = '0.22.1' WHERE varname = 'DB_VERSION'" before the upgrader
		// can pick it up.
		$this->assertNull (getDBUpgradePath ('0.22.2', CODE_VERSION));
	}
}
