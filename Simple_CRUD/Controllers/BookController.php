<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //aama books.index path key aaypo kem resourses ma view ma folder banayvu books nam nu ema badhi file che etle
        // folder ni banave to khali index
        $books = Book::all();
        return view("books.index",compact('books'));
        // $books = Book::all();
        // return view("books.index" , ['books'=> $books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required',
            "author" => "required" ,
            "price" => "required"
        ]);

        // Book::create([
        //     'title' => $request->title ,
        //     'author' => $request->author,
        //     'price' => $request->price
        // ]);
        Book::create($request->all());
        return redirect("/index ")->with('success' , "book inserted successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $book = Book::findOrFail($id);
        return view('books.show' , compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $book = Book::findOrFail($id);
        return view("books.edit",compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $book = Book::findOrFail($id);

        // $book->title  = $request->title;
        // $book->author = $request->author;
        // $book->price = $request->price;

        // $book->save();
        $book->update($request->all());
        return redirect("/index")->with('success' , 'successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //delete
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect('/index')->with('success' , 'book deleted');
    }
}
