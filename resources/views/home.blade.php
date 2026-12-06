@extends('layouts.auth', ['title' => 'Dashboard - Admin'])

@section('content')
<div class="flex justify-center items-center h-screen bg-gray-300 px-6">
    <div class="p-6 max-w-md w-full bg-white shadow-md rounded-md">
        <div class="flex justify-center items-center">
            <span class="text-gray-700 font-semibold text-2xl">DASHBOARD ADMIN</span>
        </div>

        <div class="mt-4 text-gray-700 text-sm space-y-1">
            <p><span class="font-semibold">Nama:</span> {{ auth()->user()->name }}</p>
            <p><span class="font-semibold">Email:</span> {{ auth()->user()->email }}</p>
        </div>

        <form class="mt-6" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="py-2 px-4 text-center bg-red-600 rounded-md w-full text-white text-sm hover:bg-red-500 focus:outline-none">
                LOGOUT
            </button>
        </form>
    </div>
</div>
@endsection
