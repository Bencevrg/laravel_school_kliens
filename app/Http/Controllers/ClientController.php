<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class ClientController extends Controller
{
    public function home()
    {
        return view('home');
    }
    public function students()
    {
        $response = Http::get('http://localhost:8000/api/students');
        $students = $response->json()['students'];
        return view('listak', compact('students'));
    }
    public function search(Request $request)
    {
        $classes = [];
        if ($request->has('q') && $request->q != ''){
            $response = Http::get('http://localhost:8000/api/classes');
            $allClasses = $response->json()['classes'];
            $classes = collect($allClasses)->where('name', $request->q)->all();
        }
        return view('kereses', compact('classes'));
    }
    public function deleteClass($id)
    {
        Http::delete("http://localhost:8000/api/classes/" . $id);
        return redirect()->route('classes.index');
    }
}
