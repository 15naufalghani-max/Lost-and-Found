<?php

namespace Tests\Feature;

use Tests\TestCase;

class ScheduleTest extends TestCase
{
    public function test_item_expiry_is_scheduled(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('items:expire')
            ->assertExitCode(0);
    }
}