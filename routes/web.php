<?php

use Illuminate\Support\Facades\Route;


// Route Basic
Route::get('/', function () {
    return view('welcome');
});

Route::get('about', function () {
    $name = 'Arizal Anshori';
    $quote = 'Simplicity is the essence of happiness. - Cedric Bledsoe';
    // return view('aboutUs')->with('name', $name)->with('quote', $quote);
    // return view('aboutUs', compact('name', 'quote'));
    return view('aboutUs', ['name' => $name, 'quote' => $quote]);
});

Route::get('contact', function () {
    $name = 'Arizal Anshori';
    $email = 'arizalanshori42@gmail.com';
    $phone = '+628123456789';
    // return view('contactUs')->with('name', $name)->with('email', $email)->with('phone', $phone);
    // return view('contactUs', compact('name', 'email', 'phone'));
    return view('contactUs', ['name' => $name, 'email' => $email, 'phone' => $phone]);
});

// Route Grouping & Namespacing - Organize Your Routes
Route::prefix('details')->group(function () {
    Route::get('students', function () {
        return 'Students';
    })->name('students-details');
    Route::get('teachers', function () {
        return 'Teachers';
    })->name('teachers-details');
});

// Route With Parameters & Fallback
Route::get('students/{id}/{name}/{reg}', function ($id, $name, $reg) {
    return 'Student ID: ' . $id . ' Name Of Student: ' . $name . ' Registration Number: ' . $reg;
})->name('students');
Route::fallback(function () {
    return 'Page Not Found | 404';
});

