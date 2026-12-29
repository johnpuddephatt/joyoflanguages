@extends('layouts.app')
@section('title', 'This page redirects')
@section('templatecontent')
    <main class="container mx-auto flex min-h-screen max-w-3xl flex-col items-center justify-center py-16 text-center">
        <h1 class="type-lg mb-6">This page redirects</h1>

        <p class="mb-2">Visitors to “{{ $page->title }}” are currently sent to:</p>
        <p class="mb-10 break-all font-bold">{{ $page->redirect }}</p>

        <div class="flex flex-wrap justify-center gap-4">
            <x-button-link :href="$previewUrl">View this page</x-button-link>
            <x-button-link :href="url($page->redirect)">Follow the redirect</x-button-link>
        </div>

        <p class="mt-10 text-sm">You’re seeing this choice because you’ve logged in to the admin. Visitors are redirected
            automatically.</p>
    </main>
@endsection
