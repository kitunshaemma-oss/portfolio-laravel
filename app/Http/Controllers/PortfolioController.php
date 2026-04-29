<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Contact;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.index');
    }

    public function about()
    {
        return view('portfolio.about');
    }

    public function skills()
    {
        $skills = ['HTML', 'CSS', 'Java', 'Python', 'MySQL', 'GitHub', 'Merise', 'PowerPoint', 'Word', 'Excel', 'Arduino'];
        return view('portfolio.skills', compact('skills'));
    }

    public function projects()
    {
        $projects = Project::latest()->get();
        return view('portfolio.projects', compact('projects'));
    }

    public function contact()
    {
        return view('portfolio.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        Contact::create($validated);

        return redirect()->route('contact')->with('success', 'Message envoyé avec succès !');
    }
}