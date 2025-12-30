@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-6">
        <div class="max-w-md text-center">
            <h1 class="text-6xl font-bold text-gray-900">404</h1>
            <p class="mt-4 text-lg text-gray-600">Sorry, the page you’re looking for could not be found.</p>
            <div class="mt-6 flex justify-center gap-4">
                <a href="{{ route('home') }}"
                   class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                    Go Home
                </a>
                <a href="{{ url()->previous() }}"
                   class="rounded-md border border-gray-300 px-5 py-2 text-gray-700 hover:bg-gray-100">
                    Go Back
                </a>
            </div>
        </div>
    </div>
@endsection
