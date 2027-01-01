<?php

declare(strict_types=1);

namespace JustCarmen\Webtrees\Module\FancyResearchLinks\Plugin;

use Fisharebest\Webtrees\I18N;
use JustCarmen\Webtrees\Module\FancyResearchLinks\FancyResearchLinksModule;

class DEU_NSDAPMembershipFilesPlugin extends FancyResearchLinksModule
{
	public function pluginLabel(): string
    {
		return I18N::translate('NSDAP Membership Files Search');
	}

	public function pluginName(): string
	{
		return strtolower(basename(__FILE__, 'Plugin.php'));
	}

	public function researchArea(): string
    {
		return 'DEU';
	}

	public function researchLink($attributes): string
    {
		$name = $attributes['NAME'];
		$year = $attributes['YEAR'];
		$plac = $attributes['PLACE'];

		$place = '';

		$birthyear	= $year['BIRT'];

		if (!empty($plac['BIRT'])) {
			$place = $plac['BIRT'];
		}
		else if (!empty($plac['DEAT'])) {
			$place = $plac['DEAT'];
		}

		return 'https://nsdap-kartei.de/?nachname=' . $name['surname'] . '&vorname=' . $name['givn'] . '&geb=' . $birthyear . '&ort=' . $place;
	}
}
