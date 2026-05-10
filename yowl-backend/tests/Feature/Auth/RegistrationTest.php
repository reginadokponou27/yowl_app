<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

test('un utilisateur trop jeune ne peut pas s\'inscrire', function () {
    // Arrange: Date pour quelqu'un qui n'a pas 13 ans
    $tooYoungDate = now()->subYears(12)->toDateString();

    // Act & Assert
    postJson('/api/signup', [
        'pseudo' => 'TestUser',
        'firstname' => 'Test',
        'lastname' => 'User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'birth_date' => $tooYoungDate, // Utilise le bon nom de champ
    ])
        ->assertStatus(422) // Erreur de validation attendue
        ->assertJsonValidationErrorFor('birth_date'); // L'erreur concerne bien la date
});

test('un utilisateur trop âgé ne peut pas s\'inscrire', function () {
    // Arrange: Date pour quelqu'un qui a plus de 35 ans
    $tooOldDate = now()->subYears(36)->toDateString();

    // Act & Assert
    postJson('/api/signup', [
        'pseudo' => 'TestUser',
        'firstname' => 'Test',
        'lastname' => 'User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'birth_date' => $tooOldDate, // Utilise le bon nom de champ
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrorFor('birth_date');
});

test('un utilisateur avec un âge valide peut s\'inscrire', function () {
    // Arrange: Date pour quelqu'un qui a 25 ans
    // $validDate = now()->subYears(25)->toDateString();
    $validDate = now()->subYears(25);

    // Act & Assert
    postJson('/api/signup', [
        'pseudo' => 'ValidUser',
        'firstname' => 'Valid',
        'lastname' => 'User',
        'email' => 'valid@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'birth_date' => $validDate, // Utilise le bon nom de champ
    ])
        ->assertStatus(201); // Succès attendu
});
