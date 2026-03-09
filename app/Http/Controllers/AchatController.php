<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\AchatDetail;
use App\Models\Article;
use App\Models\Depot;
use App\Models\Fournisseur;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Achat::with(['fournisseur', 'details']);

        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date_achat', [$request->date_debut, $request->date_fin]);
        }

        if ($request->filled('numero_achat')) {
            $query->where('numero_achat', 'like', '%' . $request->numero_achat . '%');
        }

        $achats = $query->orderBy('created_at', 'desc')->paginate(15);
        $fournisseurs = Fournisseur::orderBy('nom')->get();

        // Statistiques globales
        $stats = [
            'total_achats'            => Achat::count(),
            'montant_total'           => Achat::sum('montant_total'),
            'achats_mois'             => Achat::whereMonth('date_achat', now()->month)->whereYear('date_achat', now()->year)->count(),
            'montant_mois'            => Achat::whereMonth('date_achat', now()->month)->whereYear('date_achat', now()->year)->sum('montant_total'),
            'nb_fournisseurs_actifs'  => Achat::distinct('fournisseur_id')->count('fournisseur_id'),
        ];

        return view('pages.achats.index', compact('achats', 'fournisseurs', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $articles = Article::orderBy('designation')->get();
        $depots = Depot::orderBy('designation')->get();

        return view('pages.achats.create', compact('fournisseurs', 'articles', 'depots'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date_achat'    => 'required|date',
            'fournisseur_id'=> 'required|exists:fournisseurs,id',
            'articles'      => 'required|array|min:1',
            'articles.*.article_id' => 'required|exists:articles,id',
            'articles.*.depot_id'   => 'required|exists:depots,id',
            'articles.*.quantite'   => 'required|numeric|min:0.01',
            'articles.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $achat = Achat::create([
                'date_achat'     => $request->date_achat,
                'fournisseur_id' => $request->fournisseur_id,
                'designation'    => $request->designation,
            ]);

            $montantTotal = 0;
            foreach ($request->articles as $articleData) {
                $prixTotal = $articleData['quantite'] * $articleData['prix_unitaire'];
                $montantTotal += $prixTotal;

                AchatDetail::create([
                    'achat_id'      => $achat->id,
                    'article_id'    => $articleData['article_id'],
                    'depot_id'      => $articleData['depot_id'],
                    'quantite'      => $articleData['quantite'],
                    'prix_unitaire' => $articleData['prix_unitaire'],
                    'prix_total'    => $prixTotal,
                ]);

                // Incrémenter le stock dans le dépôt
                $stock = Stock::firstOrCreate(
                    ['article_id' => $articleData['article_id'], 'depot_id' => $articleData['depot_id']],
                    ['quantite_disponible' => 0, 'quantite_reserve' => 0, 'quantite_minimale' => 0]
                );
                $stock->increment('quantite_disponible', $articleData['quantite']);
            }

            $achat->update(['montant_total' => $montantTotal]);

            DB::commit();

            return redirect()->route('gestions_achats.show', $achat->id)
                ->with('success', 'Achat créé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Erreur lors de la création de l\'achat: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(String $id)
    {
        $achat = Achat::with(['fournisseur', 'details.article', 'details.depot'])->findOrFail($id);
        return view('pages.achats.show', compact('achat'));
    }

    /**
     * Print the specified achat.
     */
    public function printAchat(String $id)
    {
        $achat = Achat::with(['fournisseur', 'details.article', 'details.depot'])->findOrFail($id);
        return view('pages.achats.print', compact('achat'));
    }

    /**
     * Show the form for editing the resource.
     */
    public function edit(String $id)
    {
        $achat = Achat::with(['fournisseur', 'details.article', 'details.depot'])->findOrFail($id);
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $articles = Article::orderBy('designation')->get();
        $depots = Depot::orderBy('designation')->get();

        return view('pages.achats.edit', compact('achat', 'fournisseurs', 'articles', 'depots'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $request->validate([
            'date_achat'    => 'required|date',
            'fournisseur_id'=> 'required|exists:fournisseurs,id',
            'articles'      => 'required|array|min:1',
            'articles.*.article_id' => 'required|exists:articles,id',
            'articles.*.depot_id'   => 'required|exists:depots,id',
            'articles.*.quantite'   => 'required|numeric|min:0.01',
            'articles.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        $achat = Achat::with('details')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Annuler le stock des anciens détails
            foreach ($achat->details as $detail) {
                $stock = Stock::where('article_id', $detail->article_id)
                    ->where('depot_id', $detail->depot_id)->first();
                if ($stock) {
                    $stock->decrement('quantite_disponible', $detail->quantite);
                }
            }

            // Supprimer les anciens détails
            $achat->details()->delete();

            // Mettre à jour l'achat
            $achat->update([
                'date_achat'     => $request->date_achat,
                'fournisseur_id' => $request->fournisseur_id,
                'designation'    => $request->designation,
            ]);

            // Créer les nouveaux détails et incrémenter le stock
            $montantTotal = 0;
            foreach ($request->articles as $articleData) {
                $prixTotal = $articleData['quantite'] * $articleData['prix_unitaire'];
                $montantTotal += $prixTotal;

                AchatDetail::create([
                    'achat_id'      => $achat->id,
                    'article_id'    => $articleData['article_id'],
                    'depot_id'      => $articleData['depot_id'],
                    'quantite'      => $articleData['quantite'],
                    'prix_unitaire' => $articleData['prix_unitaire'],
                    'prix_total'    => $prixTotal,
                ]);

                $stock = Stock::firstOrCreate(
                    ['article_id' => $articleData['article_id'], 'depot_id' => $articleData['depot_id']],
                    ['quantite_disponible' => 0, 'quantite_reserve' => 0, 'quantite_minimale' => 0]
                );
                $stock->increment('quantite_disponible', $articleData['quantite']);
            }

            $achat->update(['montant_total' => $montantTotal]);

            DB::commit();

            return redirect()->route('gestions_achats.show', $achat->id)
                ->with('success', 'Achat mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Erreur lors de la modification de l\'achat: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $achat = Achat::with('details')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Annuler le stock des détails
            foreach ($achat->details as $detail) {
                $stock = Stock::where('article_id', $detail->article_id)
                    ->where('depot_id', $detail->depot_id)->first();
                if ($stock) {
                    $stock->decrement('quantite_disponible', $detail->quantite);
                }
            }

            $achat->delete();

            DB::commit();

            return redirect()->route('gestions_achats.index')
                ->with('success', 'Achat supprimé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('gestions_achats.index')
                ->with('error', 'Erreur lors de la suppression de l\'achat: ' . $e->getMessage());
        }
    }
}
