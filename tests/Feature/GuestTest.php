<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it creates and lists a guest', function () {
    $createResponse = $this->post('/admin/guests', [
        'nome' => 'Maria Silva',
        'tipodocumento' => 'BI',
        'numerodocumento' => '123456789',
        'telefone' => '923456789',
        'nacionalidade' => 'Angolana',
        'email' => 'maria@example.com',
    ]);

    $createResponse->assertRedirect('/admin/guests');
    $this->assertDatabaseHas('hospedes', [
        'nome' => 'Maria Silva',
        'numeroDocumento' => '123456789',
        'email' => 'maria@example.com',
    ]);

    $indexResponse = $this->get('/admin/guests');

    $indexResponse->assertOk();
    $indexResponse->assertSee('Maria Silva');
});

test('it downloads the guest report as PDF', function () {
    $response = $this->get('/admin/guests/report');

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    $response->assertDownload('relatorio-hospedes.pdf');
});
