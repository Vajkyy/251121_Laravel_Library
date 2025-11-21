<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function booksWithCopies()
    {
        return Book::with("toCopies")->get();
    }
    public function myReservationBooks()
    {
        return Book::with("toReservations")
            ->get();
    }
    public function specialAuthors($speciality)
    {
        return Book::where('author', 'LIKE', $speciality . "%")->get();
    }

    
}
