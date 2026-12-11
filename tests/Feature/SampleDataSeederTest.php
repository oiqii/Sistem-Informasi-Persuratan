<?php

namespace Tests\Feature;

use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_is_seeded_up_to_five_records_per_module_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, SuratMasuk::count());
        $this->assertSame(5, SuratKeluar::count());
        $this->assertSame(5, Disposisi::count());
    }
}
