<?php

namespace App\Http\Controllers;

use App\Models\SessionUtilisa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class SessionUtilisaController extends Controller
{
    /**
     * Affiche la liste des sessions utilisateurs
     */
    public function index()
    {
        $sessions = SessionUtilisa::with('prestataire')
            ->join('user', 'session_utilisa.login', '=', 'user.user_username')
            ->join('presta', 'session_utilisa.codpresta', '=', 'presta.codpresta')
            ->select('session_utilisa.*', DB::raw("CONCAT(user.user_first_name, ' ', user.user_last_name) as nomuser"), 'presta.nompresta')
            ->orderBy('session_utilisa.date', 'desc')
            ->orderBy('session_utilisa.heure', 'desc')
            ->paginate(10);
            
        return view('sessionutilisa.index', compact('sessions'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $utilisateurs = DB::table('user')
            ->select('user_username as login', DB::raw("CONCAT(user_first_name, ' ', user_last_name) as nomuser"))
            ->orderBy('user_first_name')
            ->get();
            
        return view('sessionutilisa.create', compact('utilisateurs'));
    }

    /**
     * Enregistre une nouvelle session
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|exists:user,user_username',
            'date' => 'required|date',
            'heure' => 'required',
            'codpresta' => 'required|exists:presta,codpresta'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        SessionUtilisa::create($request->all());

        return redirect()->route('sessions.index')
            ->with('success', 'Session créée avec succès.');
    }

    /**
     * Affiche une session spécifique
     */
    public function show($login, $date)
    {
        $session = DB::table('session_utilisa')
            ->join('user', 'session_utilisa.login', '=', 'user.user_username')
            ->join('presta', 'session_utilisa.codpresta', '=', 'presta.codpresta')
            ->select('session_utilisa.*', DB::raw("CONCAT(user.user_first_name, ' ', user.user_last_name) as nomuser"), 'presta.nompresta')
            ->where('session_utilisa.login', $login)
            ->where('session_utilisa.date', $date)
            ->first();

        if (!$session) {
            return redirect()->route('sessions.index')
                ->with('error', 'Session non trouvée.');
        }

        return view('sessionutilisa.show', compact('session'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit($login, $date)
    {
        $session = DB::table('session_utilisa')
            ->where('login', $login)
            ->where('date', $date)
            ->first();

        if (!$session) {
            return redirect()->route('sessions.index')
                ->with('error', 'Session non trouvée.');
        }

        $utilisateurs = DB::table('user')
            ->select('user_username as login', DB::raw("CONCAT(user_first_name, ' ', user_last_name) as nomuser"))
            ->orderBy('user_first_name')
            ->get();

        return view('sessionutilisa.edit', compact('session', 'utilisateurs'));
    }

    /**
     * Met à jour une session
     */
    public function update(Request $request, $login, $date)
    {
        $validator = Validator::make($request->all(), [
            'heure' => 'required',
            'codpresta' => 'required|exists:presta,codpresta'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::table('session_utilisa')
            ->where('login', $login)
            ->where('date', $date)
            ->update($request->only(['heure', 'codpresta']));

        return redirect()->route('sessions.index')
            ->with('success', 'Session mise à jour avec succès.');
    }

    /**
     * Supprime une session
     */
    public function destroy($login, $date)
    {
        DB::table('session_utilisa')
            ->where('login', $login)
            ->where('date', $date)
            ->delete();

        return redirect()->route('sessions.index')
            ->with('success', 'Session supprimée avec succès.');
    }

    /**
     * Recherche des sessions
     */
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $sessions = DB::table('session_utilisa')
            ->join('user', 'session_utilisa.login', '=', 'user.user_username')
            ->join('presta', 'session_utilisa.codpresta', '=', 'presta.codpresta')
            ->select('session_utilisa.*', DB::raw("CONCAT(user.user_first_name, ' ', user.user_last_name) as nomuser"), 'presta.nompresta')
            ->where(function($q) use ($query) {
                $q->where('user.user_first_name', 'like', "%{$query}%")
                  ->orWhere('user.user_last_name', 'like', "%{$query}%")
                  ->orWhere('session_utilisa.date', 'like', "%{$query}%")
                  ->orWhere('session_utilisa.login', 'like', "%{$query}%")
                  ->orWhere('presta.nompresta', 'like', "%{$query}%");
            })
            ->orderBy('session_utilisa.date', 'desc')
            ->orderBy('session_utilisa.heure', 'desc')
            ->paginate(10);
            
        return view('sessionutilisa.index', compact('sessions'));
    }
} 