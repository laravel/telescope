<?php

namespace Laravel\Telescope\Tests\Http;

use Laravel\Telescope\Http\Middleware\Authorize;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\Tests\FeatureTestCase;

class ThemeTest extends FeatureTestCase
{
    /** {@inheritdoc} */
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([Authorize::class]);
    }

    /** {@inheritdoc} */
    #[\Override]
    protected function tearDown(): void
    {
        Telescope::$useDarkTheme = false;

        parent::tearDown();
    }

    public function test_theme_follows_the_system_by_default()
    {
        $this->get('/telescope')
            ->assertOk()
            ->assertSeeHtml('<style data-scheme="dark" media="(prefers-color-scheme: dark)">');
    }

    public function test_night_makes_dark_the_default_theme()
    {
        Telescope::night();

        $this->get('/telescope')
            ->assertOk()
            ->assertSeeHtml('<style data-scheme="dark" media="all">');
    }
}
