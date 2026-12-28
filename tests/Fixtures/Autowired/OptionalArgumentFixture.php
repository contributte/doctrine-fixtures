<?php declare(strict_types = 1);

namespace Tests\Fixtures\Autowired;

use DateTimeZone;

class OptionalArgumentFixture extends AbstractLocaleFixture
{

	public function __construct(public ?DateTimeZone $timezone = null, public string $locale = 'cs_CZ')
	{
	}

}
