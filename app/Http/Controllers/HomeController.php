<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\User;
use App\Models\Specialization;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $perPage = $request->get('per_page', 10);

        $doctorQuery = User::where('role', 'doctor')
            ->with([
                'doctorProfile.specialization',
                'doctorProfile.services'
            ]);

        if ($request->filled('specialization')) {
            $doctorQuery->whereHas('doctorProfile', function ($q) use ($request) {
                $q->where('specialization_id', $request->specialization);
            });
        }

        $doctors = $doctorQuery
            ->paginate($perPage)
            ->withQueryString();

        $specializations = Specialization::orderBy('name')->get();

        $articles = Article::latest()
            ->paginate(6)
            ->withQueryString();

        $latestArticles = Article::latest()
            ->take(3)
            ->get();


        return view('home.index', compact(
            'doctors',
            'specializations',
            'articles',
            'latestArticles'
        ));
    }
}
