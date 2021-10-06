<?php

/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 * @trademark  HUBzero is a registered trademark of The Regents of the University of California.
 */

defined('_HZEXEC_') or die();

use Hubzero\Content\Migration\Base;

class Migration20211005154721PlgCronPsrsearch extends Base
{

	public function up()
	{
		$this->addPluginEntry('cron', 'psrsearch');
	}

	public function down()
	{
		$this->deletePluginEntry('cron', 'psrsearch');
	}
}

