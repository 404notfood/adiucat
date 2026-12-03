<?php

namespace App\Http\Controllers;

use App\Services\LevelProgressionService;

class HomeController extends Controller
{
    private $progressionService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(LevelProgressionService $progressionService)
    {
        $this->middleware('auth');
        $this->progressionService = $progressionService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $position = $this->progressionService->currentPosition(auth()->user());
        $mapData = $this->progressionService->dashboardMapData($position['level']);

        return view('dashboard', [
            'level' => $position['level'],
            'step' => $position['step'],
            'towns' => $mapData['list'],
            'title' => $mapData['title'],
        ]);
    }
}
