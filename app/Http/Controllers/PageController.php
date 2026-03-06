<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function about() {
        $data = [
            'titre' => 'À propos de nous',
            'description' => 'Nous sommes une équipe passionnée par Laravel !'
        ];
        return view('about', $data);
    }

    public function services() {
        $services = [
            ['nom' => 'Développement Web', 'prix' => '1500€'],
            ['nom' => 'Design UI/UX', 'prix' => '800€'],
            ['nom' => 'SEO', 'prix' => '500€']
        ];
        return view('services', compact('services'));
    }

    public function contact() {
        $contacts = [
            'email' => 'contact@monsite.com',
            'telephone' => '01 23 45 67 89',
            'adresse' => '123 Rue Laravel, Paris'
        ];
        return view('contact', compact('contacts'));
    }

    public function blog() {
        $articles = [
            ['id'=>1,'titre'=>'Article 1','auteur'=>'Alice','date'=>'2026-03-01','extrait'=>'Extrait du premier article...'],
            ['id'=>2,'titre'=>'Article 2','auteur'=>'Bob','date'=>'2026-03-02','extrait'=>'Extrait du deuxième article...'],
            ['id'=>3,'titre'=>'Article 3','auteur'=>'Claire','date'=>'2026-03-03','extrait'=>'Extrait du troisième article...']
        ];
        return view('blog', compact('articles'));
    }

    public function article($id) {
        $contenus = [
            1 => ['titre'=>'Article 1','auteur'=>'Alice','contenu'=>'Contenu complet du premier article...'],
            2 => ['titre'=>'Article 2','auteur'=>'Bob','contenu'=>'Contenu complet du deuxième article...'],
            3 => ['titre'=>'Article 3','auteur'=>'Claire','contenu'=>'Contenu complet du troisième article...']
        ];
        if(!isset($contenus[$id])) abort(404);
        return view('article', ['article' => $contenus[$id]]);
    }

    // Routes dynamiques TP
    public function calculer($a,$b) {
        $somme = $a + $b;
        return "La somme de $a et $b est $somme";
    }

    public function age($age) {
        return $age >= 18 ? "Vous êtes majeur" : "Vous êtes mineur";
    }

    public function equipe($membre = null) {
        $membres = ['Alice','Bob','Claire','David','Emma'];
        if($membre) return "Membre : $membre";
        return "Toute l'équipe : ".implode(', ', $membres);
    }
}