<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class AdminContactController extends Controller
{
    /**
     * Menampilkan daftar pesan dari pengunjung.
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('post.contacts.index', compact('contacts'));
    }
}