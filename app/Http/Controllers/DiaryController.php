<?php

namespace App\Http\Controllers;
use App\Models\Diary;
use Illuminate\Http\Request;

class DiaryController extends Controller
{
    public function index(){
        $diaries = Diary::all();
        return view("diary.index", compact("diaries"));
    }

    public function show(Diary $diary) {
        return view("diary.show",compact("diary") );
    }
    public function create()
    {
        return view("diary.create");
    }
    public function store(Request $request)
    {
        $request->validate([
            "title" => ["required", "max:100"],
            "body" => ["required", "max:255"],
            "date" => ["required", "date"],
        ]);

        Diary::create([
            "title" => $request->title,
            "body" => $request->body,
            "date" => $request->date,
        ]);
        
        return redirect("/diaries");
    }
}
