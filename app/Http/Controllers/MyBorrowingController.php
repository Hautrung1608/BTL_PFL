<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Độc giả xem lịch sử mượn sách của chính mình. */
class MyBorrowingController extends Controller
{
    public function index(Request $request)
    {
        $reader = $request->user()->reader;

        $borrowings = $reader
            ? $reader->borrowings()->with('details.book.author')->latest('id')->paginate(10)
            : null;

        return view('my-borrowings.index', compact('reader', 'borrowings'));
    }
}
