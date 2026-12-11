<?php

test('the application returns a successful login page', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});
