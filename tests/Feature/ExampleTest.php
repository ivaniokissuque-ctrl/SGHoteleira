<?php

test('the application redirects to the dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect('/admin/dashboard');
});

test('the dashboard renders successfully', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertOk();
    $response->assertSee('Painel');
});
