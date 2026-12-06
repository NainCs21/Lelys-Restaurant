<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * Carga el menú real desde database/sql/menu.sql (requiere que existan las localidades).
     */
    protected function loadMenu(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/menu.sql')));
    }
}