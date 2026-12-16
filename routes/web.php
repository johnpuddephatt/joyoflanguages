<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::redirect('italianpodcast', 'https://italian.joyoflanguages.com/podcast');
Route::redirect('learn-italian', 'https://italian.joyoflanguages.com/join');

// First-party proxy for ConvertKit newsletter signup. Registered without a
// domain constraint so it works on every language subdomain. See
// App\Http\Controllers\NewsletterController for why this is server-side.
Route::post("newsletter/subscribe", [
    \App\Http\Controllers\NewsletterController::class,
    "subscribe",
])->name("newsletter.subscribe");

Route::post("newsletter/visit", [
    \App\Http\Controllers\NewsletterController::class,
    "visit",
])->name("newsletter.visit");

Route::domain(
    "{language:slug}." . parse_url(config("app.url"), PHP_URL_HOST)
)->group(function () {

    Route::get("posts/{post:slug}", [
        \App\Http\Controllers\PostController::class,
        "show",
    ])->name("language.post.show");

    Route::get("podcast/{podcast:slug}", [
        \App\Http\Controllers\PodcastController::class,
        "show",
    ])->name("language.podcast.show");

    Route::get("podcast/{podcast:slug}/audio", [
        \App\Http\Controllers\PodcastController::class,
        "audio",
    ])->name("language.podcast.audio");

    Route::get("{page}", [\App\Http\Controllers\PageController::class, "show"])
        ->where("page", "^(?!nova).*")
        ->name("language.page.show");
});

// The bare-domain home and blog pages have been retired in favour of the
// Italian site. Other bare-domain routes (Nova, legacy redirects) remain.
Route::domain(parse_url(config("app.url"), PHP_URL_HOST))->group(function () {
    Route::permanentRedirect("/", "https://italian.joyoflanguages.com");
    Route::permanentRedirect("blog", "https://italian.joyoflanguages.com/blog");
});

Route::get("posts/{post:slug}", [
    \App\Http\Controllers\PostController::class,
    "show",
])->name("post.show");


Route::get("wp-content/{path}", function (Request $request, $path) {
    return redirect('https://joyoflanguages-legacymedia.ams3.digitaloceanspaces.com/wp-content/' . $path);
})->where('path', '.*');

// Route::get("podcast/{podcast:slug}", [
//     \App\Http\Controllers\PodcastController::class,
//     "show",
// ])->name("podcast.show");

Route::get("password/reset", function (Request $request) {
    return redirect("/nova/password/reset/" . $request->token);
})->name("password.reset");


Route::get("cookies", function () {
    return view("cookies");
})->name("cookies");

Route::get("brand", function () {
    return view("brand");
})->name("brand");

Route::get("{page}", [\App\Http\Controllers\PageController::class, "show"])
    ->where("page", "^(?!nova).*")
    ->name("page.show");
