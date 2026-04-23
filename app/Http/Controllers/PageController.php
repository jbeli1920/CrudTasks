<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PageController extends Controller
{
    // Page d'accueil
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        $data = [
            'titre' => 'À propos de nous',
            'description' => 'Nous sommes une équipe passionnée par Laravel !'
        ];
        return view('about', $data);
    }

    public function contact()
    {
        $contacts = [
            'email' => 'contact@monsite.com',
            'telephone' => '01 23 45 67 89',
            'adresse' => '123 Rue Laravel, Paris'
        ];
        return view('contact', ['contacts' => $contacts]);
    }

    public function services()
    {
        $services = [
            ['nom' => 'Développement Web', 'prix' => '1500€'],
            ['nom' => 'Design UI/UX', 'prix' => '800€'],
            ['nom' => 'SEO', 'prix' => '500€']
        ];
        return view('services', compact('services'));
    }

    public function blogs()
    {

        $articles =
            [
                ['nomarticle' => 'Développement Web', 'prix' => '1500€', 'descreption' => 'jggtf'],
                ['nomarticle' => 'Design UI/UX', 'prix' => '800€', 'descreption' => 'jhjhhyyy'],
                ['nomarticle' => 'SEO', 'prix' => '500€', 'descreption' => 'jhjh']
            ];
        return view('blogs', compact('articles'));

    }
}

