<?php

namespace Tests\Feature;

use App\Models\Flayer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FlayerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@saans.sch.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_can_upload_publish_toggle_and_delete_flayer(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/flayers')
            ->assertStatus(200)
            ->assertSee('Flayer');

        $pdf = UploadedFile::fake()->create('tabloid-saans.pdf', 150, 'application/pdf');

        $response = $this->actingAs($this->admin)
            ->post('/admin/flayers', [
                'title' => 'Tabloid SAANS Edisi 1',
                'description' => 'Edisi perdana tabloid digital SAANS.',
                'pdf_file' => $pdf,
                'is_published' => '1',
            ]);

        $response->assertRedirect('/admin/flayers');
        $response->assertSessionHas('status');

        $flayer = Flayer::firstOrFail();
        $this->assertSame('Tabloid SAANS Edisi 1', $flayer->title);
        $this->assertTrue($flayer->is_published);
        $this->assertFileExists(public_path($flayer->pdf_path));

        // Public page renders the tabloid flipbook viewer
        $this->get('/flayer')
            ->assertStatus(200)
            ->assertSee('Tabloid SAANS Edisi 1')
            ->assertSee('flayer-viewer-root');

        // Toggle to draft
        $this->actingAs($this->admin)
            ->post('/admin/flayers/'.$flayer->id.'/toggle')
            ->assertRedirect('/admin/flayers');

        $flayer->refresh();
        $this->assertFalse($flayer->is_published);

        $this->get('/flayer')
            ->assertStatus(200)
            ->assertSee('Belum Ada Flayer yang Dipublikasikan');

        // Delete flayer and verify file cleanup
        $pdfFullPath = public_path($flayer->pdf_path);
        $this->actingAs($this->admin)
            ->delete('/admin/flayers/'.$flayer->id)
            ->assertRedirect('/admin/flayers');

        $this->assertDatabaseCount('flayers', 0);
        $this->assertFileDoesNotExist($pdfFullPath);
    }
}
