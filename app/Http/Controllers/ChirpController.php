<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChirpController extends Controller
{
    public function index()
    {
        // Menyiapkan data dummy (Simulasi data dari database)
        $chirps = [
            [
                'author' => 'Muhammad Nafis',
                'message' => 'Just deployed my first Laravel app to the cloud! 🚀',
                'time' => '5 minutes ago'
            ],
            [
                'author' => 'John Smith',
                'message' => 'Laravel makes web development fun again!',
                'time' => '1 hour ago'
            ],
            [
                'author' => 'Alice Johnson',
                'message' => 'Working on something cool with Chirper...',
                'time' => '3 hours ago'
            ]
        ];

        // Kirim data ke view 'welcome'
        return view('welcome', ['chirps' => $chirps]);
    }
}