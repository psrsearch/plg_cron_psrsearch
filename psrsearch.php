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
include_once Component::path('com_psrsearch') . '/models/Plots.php';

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
			),
			array(
				'name' => 'psrsearchStageUnfinishedPlots',
				'label' => Lang::txt('PLG_CRON_PSRSEARCH_STAGE_UNFINISHED_PLOTS'),
				'params' => ''
			)
		);

		return $obj;
	}

	public function psrsearchRollups()
	{
		Models\ViewedPlots::rollupViews();
		Models\ViewedPlots::rollupYears();
		Models\ViewedPlots::rollupMonths();
		Models\ViewedPlots::rollupWeeks();
		Models\ViewedPlots::rollupTotals();

		return true;
	}

	public function psrsearchStageUnfinishedPlots()
	{
		// staging survey_id 8
		Models\Plots::stage_unfinished_plots(8,20000);
		return true;
	}
}
