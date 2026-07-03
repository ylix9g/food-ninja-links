<?php

use App\Models\ShortLink;
use App\Models\Visit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('landing page is accessible', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
});

test('user can shorten a link and it gets logged in session', function () {
    $originalUrl = 'https://google.com/search?q=test';
    
    $response = $this->post('/shorten', [
        'original_url' => $originalUrl,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('short_links', [
        'original_url' => $originalUrl,
    ]);

    $link = ShortLink::first();
    expect($link)->not->toBeNull();
    expect($link->code)->toHaveLength(6);

    $recentLinks = session('recent_links');
    expect($recentLinks)->toHaveCount(1);
    expect($recentLinks[0]['original_url'])->toBe($originalUrl);
});

test('user can shorten a link with custom alias', function () {
    $originalUrl = 'https://laravel.com';
    $customCode = 'laravel-docs';

    $response = $this->post('/shorten', [
        'original_url' => $originalUrl,
        'custom_code' => $customCode,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('short_links', [
        'original_url' => $originalUrl,
        'code' => $customCode,
    ]);
});

test('duplicate custom alias is rejected', function () {
    ShortLink::create([
        'original_url' => 'https://laravel.com',
        'code' => 'dup-code',
    ]);

    $response = $this->post('/shorten', [
        'original_url' => 'https://google.com',
        'custom_code' => 'dup-code',
    ]);

    $response->assertSessionHasErrors('custom_code');
});

test('redirecting from short URL increments clicks and registers IP', function () {
    $originalUrl = 'https://deepmind.google';
    $code = 'dm';

    $shortLink = ShortLink::create([
        'original_url' => $originalUrl,
        'code' => $code,
    ]);

    $response = $this->withServerVariables(['REMOTE_ADDR' => '12.34.56.78'])
        ->get('/' . $code);

    $response->assertRedirect($originalUrl);
    
    $this->assertDatabaseHas('visits', [
        'short_link_id' => $shortLink->id,
        'ip_address' => '12.34.56.78',
    ]);

    expect($shortLink->visits()->count())->toBe(1);
});
