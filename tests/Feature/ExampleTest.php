<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_displays_only_public_medicines(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Apotek Rizqina Farma');
        $response->assertSee('Paracetamol 500 mg (Sanmol)');
        $response->assertDontSee('Amoxicillin 500 mg');
    }

    public function test_seeded_users_and_pharmacy_relations_are_valid(): void
    {
        $this->seed();

        $pemilik = User::where('email', 'pemilik@rizqinafarma.test')->firstOrFail();
        $staf = User::where('email', 'staf@rizqinafarma.test')->firstOrFail();

        $this->assertTrue($pemilik->isPemilik());
        $this->assertFalse($pemilik->isStaf());
        $this->assertTrue($staf->isStaf());
        $this->assertFalse($staf->isPemilik());

        $this->assertGreaterThanOrEqual(5, Category::count());
        $this->assertGreaterThanOrEqual(3, Supplier::count());
        $this->assertGreaterThanOrEqual(8, Medicine::count());
        $this->assertGreaterThanOrEqual(2, Sale::count());

        $this->assertGreaterThan(0, Medicine::lowStock()->count());
        $this->assertGreaterThan(0, Medicine::nearExpiry(30)->count());
    }
}
