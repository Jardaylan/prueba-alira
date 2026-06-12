<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test de integración end-to-end para el módulo de Notas de Clientes.
 *
 * Usa SQLite en memoria (definido en .env.testing) con RefreshDatabase
 * para garantizar aislamiento entre tests.
 */
class NoteApiTest extends TestCase
{
    use RefreshDatabase;

    private string $validClientId;
    private string $validNoteId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validClientId = '550e8400-e29b-41d4-a716-446655440000';
        $this->validNoteId   = 'f47ac10b-58cc-4372-a567-0e02b2c3d479';
    }

    // -------------------------------------------------------------------------
    // POST /api/notes — Creación de notas
    // -------------------------------------------------------------------------

    public function test_it_creates_a_note_and_returns_201(): void
    {
        $response = $this->postJson('/api/notes', [
            'id'        => $this->validNoteId,
            'client_id' => $this->validClientId,
            'content'   => 'Esta es una nota de prueba válida.',
        ]);

        $response->assertStatus(201);
        $response->assertNoContent(201);

        $this->assertDatabaseHas('notes', [
            'id'        => $this->validNoteId,
            'client_id' => $this->validClientId,
            'content'   => 'Esta es una nota de prueba válida.',
        ]);
    }

    public function test_it_returns_422_when_id_is_missing(): void
    {
        $response = $this->postJson('/api/notes', [
            'client_id' => $this->validClientId,
            'content'   => 'Nota sin id.',
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['id'],
        ]);
    }

    public function test_it_returns_422_when_id_is_not_a_uuid(): void
    {
        $response = $this->postJson('/api/notes', [
            'id'        => 'not-a-valid-uuid',
            'client_id' => $this->validClientId,
            'content'   => 'Nota con id inválido.',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['id']);
    }

    public function test_it_returns_422_when_client_id_is_missing(): void
    {
        $response = $this->postJson('/api/notes', [
            'id'      => $this->validNoteId,
            'content' => 'Nota sin client_id.',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['client_id']);
    }

    public function test_it_returns_422_when_content_is_too_short(): void
    {
        $response = $this->postJson('/api/notes', [
            'id'        => $this->validNoteId,
            'client_id' => $this->validClientId,
            'content'   => 'Hola',  // solo 4 chars, mínimo 5
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['content']);
    }

    public function test_it_returns_422_when_content_is_too_long(): void
    {
        $response = $this->postJson('/api/notes', [
            'id'        => $this->validNoteId,
            'client_id' => $this->validClientId,
            'content'   => str_repeat('x', 1001),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['content']);
    }

    // -------------------------------------------------------------------------
    // GET /api/notes?client_id={uuid} — Listado de notas
    // -------------------------------------------------------------------------

    public function test_it_returns_notes_for_a_client_with_correct_format(): void
    {
        // Creamos dos notas para el mismo cliente
        $noteId1 = '550e8400-e29b-41d4-a716-446655440001';
        $noteId2 = '550e8400-e29b-41d4-a716-446655440002';

        $this->postJson('/api/notes', [
            'id'        => $noteId1,
            'client_id' => $this->validClientId,
            'content'   => 'Primera nota del cliente.',
        ])->assertStatus(201);

        $this->postJson('/api/notes', [
            'id'        => $noteId2,
            'client_id' => $this->validClientId,
            'content'   => 'Segunda nota del cliente.',
        ])->assertStatus(201);

        // GET: verificamos formato exacto de respuesta
        $response = $this->getJson('/api/notes?client_id=' . $this->validClientId);

        $response->assertStatus(200);
        $response->assertJsonCount(2);

        $response->assertJsonStructure([
            '*' => [
                'id',
                'client_id',
                'content',
                'created_at',
            ],
        ]);

        // Verificamos los valores exactos del primer item
        $data = $response->json();

        $this->assertEquals($noteId1, $data[0]['id']);
        $this->assertEquals($this->validClientId, $data[0]['client_id']);
        $this->assertEquals('Primera nota del cliente.', $data[0]['content']);

        // Verificamos que created_at es ISO 8601
        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}[+-]\d{2}:\d{2}$/',
            $data[0]['created_at'],
            'created_at debe estar en formato ISO 8601 con offset de timezone'
        );
    }

    public function test_it_returns_empty_array_when_client_has_no_notes(): void
    {
        $otherClientId = '550e8400-e29b-41d4-a716-446655440099';

        $response = $this->getJson('/api/notes?client_id=' . $otherClientId);

        $response->assertStatus(200);
        $response->assertExactJson([]);
    }

    public function test_it_only_returns_notes_for_the_requested_client(): void
    {
        $otherClientId = '550e8400-e29b-41d4-a716-446655440010';
        $otherNoteId   = '550e8400-e29b-41d4-a716-446655440011';

        // Nota para nuestro cliente
        $this->postJson('/api/notes', [
            'id'        => $this->validNoteId,
            'client_id' => $this->validClientId,
            'content'   => 'Nota del cliente principal.',
        ])->assertStatus(201);

        // Nota para otro cliente
        $this->postJson('/api/notes', [
            'id'        => $otherNoteId,
            'client_id' => $otherClientId,
            'content'   => 'Nota de otro cliente.',
        ])->assertStatus(201);

        $response = $this->getJson('/api/notes?client_id=' . $this->validClientId);

        $response->assertStatus(200);
        $response->assertJsonCount(1);
        $this->assertEquals($this->validClientId, $response->json()[0]['client_id']);
    }

    public function test_it_returns_422_when_client_id_query_param_is_missing(): void
    {
        $response = $this->getJson('/api/notes');

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['client_id'],
        ]);
    }

    public function test_it_returns_422_when_client_id_query_param_is_not_a_uuid(): void
    {
        $response = $this->getJson('/api/notes?client_id=invalid-uuid');

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['client_id'],
        ]);
    }
}
