<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 * @trademark  HUBzero is a registered trademark of The Regents of the University of California.
 */

defined('_HZEXEC_') or die();

use \Components\Psrsearch\Models;

include_once Component::path('com_psrsearch') . '/models/ViewedPlots.php';

class plgCronPsrsearch extends \Hubzero\Plugin\Plugin
{

	public function onCronEvents()
	{
		$this->loadLanguage();

		$obj = new stdClass();
		$obj->plugin = $this->_name;
		$obj->events = array(
			array(
				'name' => 'psrsearchRollups',
				'label' => Lang::txt('PLG_CRON_PSRSEARCH_ROLLUPS'),
				'params' => ''
			)
		);

		return $obj;
	}

	public function psrsearchRollups()
	{
		Models\ViewedPlots::rollupYears();
		Models\ViewedPlots::rollupMonths();
		Models\ViewedPlots::rollupWeeks();
		Models\ViewedPlots::rollupTotals();

		return true;
	}
}
