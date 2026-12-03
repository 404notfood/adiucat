<?php

namespace App\Http\Controllers;

use App\Services\LevelProgressionService;
use App\Services\UserNewContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class LevelController extends Controller
{
    private $progressionService;
    private $newContentService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(LevelProgressionService $progressionService, UserNewContentService $newContentService)
    {
        $this->middleware('auth');
        $this->progressionService = $progressionService;
        $this->newContentService = $newContentService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function level($level)
    {
        return $this->renderLevelView("user.levels.%d.index", [$level]);
    }

    public function levelCourses($level)
    {
        return $this->renderLevelView("user.levels.%d.courses.index", [$level]);
    }

    public function levelCourse($level,$course)
    {
        return $this->renderLevelView("user.levels.%d.courses.%d.index", [$level, $course]);
    }


    public function levelDiaporamas($level)
    {
        return $this->renderLevelView("user.levels.%d.diaporamas.index", [$level]);
    }

    public function levelDiaporama($level,$diaporama)
    {
        return $this->renderLevelView("user.levels.%d.diaporamas.%d.index", [$level, $diaporama]);
    }


    public function levelGames($level)
    {
        return $this->renderLevelView("user.levels.%d.games.index", [$level]);
    }

    public function levelGame($level,$game)
    {
        return $this->renderLevelView("user.levels.%d.games.%d.index", [$level, $game]);
    }

    public function gameResultat(Request $request)
    {
        $data = $request->validate([
            'level' => 'required|integer|min:1|max:7',
            'step' => 'required|integer|min:1',
            'mark' => 'required|integer|min:0',
            'total' => 'required|integer|min:1',
        ]);

        $result = $this->progressionService->recordGameResult(
            $request->user(),
            (int) $data['level'],
            (int) $data['step'],
            (int) $data['mark'],
            (int) $data['total']
        );

        return view('user.levels.resultat', [
            'level' => $result->level(),
            'step' => $result->step(),
            'mark' => $result->mark(),
            'total' => $result->total(),
            'message' => $result->message(),
            'passed' => $result->passed(),
            'returnUrl' => $result->returnUrl(),
        ]);
    }

    public function veure(){
        $this->newContentService->clearVeure(auth()->user());

        return view("user.levels.veure", $this->progressionService->currentPosition(auth()->user(), false));
    }

    public function escoltar(){
        $this->newContentService->clearEscoltar(auth()->user());

        return view("user.levels.escoltar", $this->progressionService->currentPosition(auth()->user(), false));
    }

    public function map(){
        $this->newContentService->clearMapa(auth()->user());
        $position = $this->progressionService->currentPosition(auth()->user());

        return view("user.levels.mapes", [
            'level' => $position['level'],
            'step' => $position['step'],
            'mapes' => $this->progressionService->mapNames(),
        ]);
    }

    public function levelMapa($level){
        $level = $this->levelRouteParameter($level);
        $this->newContentService->clearMapa(auth()->user());

        return view("user.levels.level-map", [
            'level' => $level,
            'step' => $this->progressionService->currentStepForLevel(auth()->user(), $level),
            'mapes' => $this->progressionService->mapNames(),
        ]);
    }

    public function bonus(){
        $this->newContentService->clearBonus(auth()->user());
        $position = $this->progressionService->currentPosition(auth()->user(), false);

        return view("user.levels.bonus", [
            'level' => $position['level'],
            'user_level' => $position['level'],
            'user_step' => $position['step'],
        ]);
    }

    public function video($index){
        $index = $this->integerRouteParameter($index);

        return view("user.levels.video", ['index' => $index]);
    }

    private function renderLevelView(string $pattern, array $parameters)
    {
        $safeParameters = array_map(function ($parameter) {
            return $this->integerRouteParameter($parameter);
        }, $parameters);

        $view = vsprintf($pattern, $safeParameters);

        if (! View::exists($view)) {
            abort(404);
        }

        return view($view);
    }

    private function integerRouteParameter($value): int
    {
        if (! ctype_digit((string) $value)) {
            abort(404);
        }

        return (int) $value;
    }

    private function levelRouteParameter($value): int
    {
        $level = $this->integerRouteParameter($value);

        if (! array_key_exists($level, config('max_of_levels', []))) {
            abort(404);
        }

        return $level;
    }
}
