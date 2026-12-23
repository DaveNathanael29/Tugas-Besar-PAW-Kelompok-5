<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian fitur autentikasi, otorisasi peran (RoleMiddleware),
 * serta pencarian dan filter pada katalog publik.
 */
class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function pemilik(): User
    {
        return User::where('email', 'pemilik@rizqinafarma.test')->firstOrFail();
    }

    protected function staf(): User
    {
        return User::where('email', 'staf@rizqinafarma.test')->firstOrFail();
    }

    // -----------------------------------------------------------------------
    // Autentikasi (Login & Logout)
    // -----------------------------------------------------------------------

    public function test_login_sukses_mengarahkan_ke_dashboard(): void
    {
        $this->seed();
        $pemilik = $this->pemilik();

        $response = $this->post(route('login.store'), [
            'email' => $pemilik->email,
            'password' => 'pemilik123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($pemilik);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $staf = $this->staf();

        $this->post(route('login.store'), [
            'email' => $staf->email,
            'password' => 'staf123',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');
        $this->assertAuthenticatedAs($staf);
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->seed();

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'pemilik@rizqinafarma.test',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
        $this->assertGuest();
    }

    public function test_login_ditolak_jika_akun_nonaktif(): void
    {
        $nonaktif = User::create([
            'name' => 'Staf Nonaktif',
            'email' => 'nonaktif@rizqinafarma.test',
            'password' => Hash::make('rahasia123'),
            'role' => User::ROLE_STAF,
            'telepon' => '081200009999',
            'is_active' => false,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $nonaktif->email,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Akun Anda dinonaktifkan. Hubungi pemilik apotek.',
        ]);
        $this->assertGuest();
    }

    // -----------------------------------------------------------------------
    // Proteksi Hak Akses (Role Middleware)
    // -----------------------------------------------------------------------

    public function test_staf_mendapat_403_saat_mengakses_rute_khusus_pemilik(): void
    {
        $this->seed();
        $staf = $this->staf();

        $ruteKhususPemilik = [
            '/kategori',
            '/pemasok',
            '/pengguna',
            '/laporan/penjualan',
        ];

        foreach ($ruteKhususPemilik as $url) {
            $this->actingAs($staf)
                ->get($url)
                ->assertForbidden();
        }
    }

    public function test_pemilik_dapat_mengakses_rute_khusus_pemilik(): void
    {
        $this->seed();
        $pemilik = $this->pemilik();

        $ruteKhususPemilik = [
            '/kategori',
            '/pemasok',
            '/pengguna',
            '/laporan/penjualan',
        ];

        foreach ($ruteKhususPemilik as $url) {
            $this->actingAs($pemilik)
                ->get($url)
                ->assertOk();
        }
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_rute_terproteksi(): void
    {
        $ruteTerproteksi = [
            '/dashboard',
            '/kategori',
            '/pemasok',
            '/pengguna',
            '/laporan/penjualan',
        ];

        foreach ($ruteTerproteksi as $url) {
            $this->get($url)
                ->assertRedirect(route('login'));
        }
    }

    public function test_akun_nonaktif_yang_sudah_login_mendapat_403_pada_rute_pemilik(): void
    {
        $pemilikNonaktif = User::create([
            'name' => 'Pemilik Nonaktif',
            'email' => 'pemilik.nonaktif@rizqinafarma.test',
            'password' => Hash::make('rahasia123'),
            'role' => User::ROLE_PEMILIK,
            'is_active' => false,
        ]);

        $this->actingAs($pemilikNonaktif)
            ->get('/kategori')
            ->assertForbidden();
    }

    // -----------------------------------------------------------------------
    // Katalog Publik: Pencarian (?q=) & Filter (?kategori=)
    // -----------------------------------------------------------------------

    public function test_katalog_publik_dapat_dicari_dengan_parameter_q(): void
    {
        $this->seed();

        // Cari berdasarkan nama obat
        $this->get('/?q=Paracetamol')
            ->assertOk()
            ->assertSee('Paracetamol 500 mg (Sanmol)')
            ->assertDontSee('Promag Tablet')
            ->assertDontSee('Enervon-C Multivitamin')
            ->assertDontSee('Amoxicillin 500 mg');

        // Cari berdasarkan kode obat
        $this->get('/?q=OBT-002')
            ->assertOk()
            ->assertSee('Promag Tablet')
            ->assertDontSee('Paracetamol 500 mg (Sanmol)');

        // Obat keras tidak boleh muncul meski dicari langsung
        $this->get('/?q=Amoxicillin')
            ->assertOk()
            ->assertDontSee('Amoxicillin 500 mg');
    }

    public function test_katalog_publik_dapat_difilter_dengan_parameter_kategori(): void
    {
        $this->seed();

        $pencernaan = Category::where('slug', 'pencernaan')->firstOrFail();

        $this->get('/?kategori='.$pencernaan->id)
            ->assertOk()
            ->assertSee('Promag Tablet')
            ->assertSee('Diapet Kapsul')
            ->assertDontSee('Paracetamol 500 mg (Sanmol)')
            ->assertDontSee('Enervon-C Multivitamin')
            ->assertDontSee('Amoxicillin 500 mg');

        // Filter kategori antibiotik/resep tidak boleh menampilkan obat keras
        $antibiotik = Category::where('slug', 'antibiotik-resep')->firstOrFail();

        $this->get('/?kategori='.$antibiotik->id)
            ->assertOk()
            ->assertDontSee('Amoxicillin 500 mg');
    }

    public function test_katalog_publik_mendukung_kombinasi_pencarian_dan_filter_kategori(): void
    {
        $this->seed();

        $pencernaan = Category::where('slug', 'pencernaan')->firstOrFail();

        $this->get('/?q=Promag&kategori='.$pencernaan->id)
            ->assertOk()
            ->assertSee('Promag Tablet')
            ->assertDontSee('Diapet Kapsul')
            ->assertDontSee('Paracetamol 500 mg (Sanmol)');
    }
}
