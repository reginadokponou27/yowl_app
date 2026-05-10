<?php

// tests/Feature/HomePageTest.php

test('the application returns a successful response for the signup page', function () {
    $response = $this->post('/signup');
    $response->assertStatus(200);
});