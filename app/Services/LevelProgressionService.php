<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAdvancement;
use App\ValueObjects\GameResult;

class LevelProgressionService
{
    private $newContentService;

    public function __construct(UserNewContentService $newContentService)
    {
        $this->newContentService = $newContentService;
    }

    public function currentPosition(User $user, bool $nextStep = true): array
    {
        $level = 1;
        $step = 1;
        $lastAdvancement = $this->lastAdvancement($user);

        if ($lastAdvancement !== null) {
            $level = $lastAdvancement->level;
            $step = $lastAdvancement->step + ($nextStep ? 1 : 0);
        }

        return $this->normalizePosition($level, $step);
    }

    public function currentStepForLevel(User $user, int $level): int
    {
        $lastAdvancement = UserAdvancement::where('user_id', $user->id)
            ->where('level', $level)
            ->orderByDesc('id')
            ->first();

        $step = $lastAdvancement === null ? 1 : $lastAdvancement->step + 1;
        $maxOfLevels = $this->maxOfLevels();

        return min($step, $maxOfLevels[$level] ?? $step);
    }

    public function recordGameResult(User $user, int $level, int $step, int $mark, int $total): GameResult
    {
        $message = $mark === $total ? 'Perfecte!' : 'Molt bé!';
        $passed = $mark >= ceil($total / 2);

        if (! $passed) {
            return new GameResult($level, $step, $mark, $total, 'Ho tornem a fer ?', false, "/l/$level/g/$step");
        }

        UserAdvancement::firstOrCreate([
            'user_id' => $user->id,
            'level' => $level,
            'step' => $step,
        ]);

        $nextRoute = config("parcours.l.$level.g.$step");
        $this->newContentService->markFromRoute($user, $nextRoute);

        return new GameResult($level, $step, $mark, $total, $message, true, '/dashboard');
    }

    public function mapNames(): array
    {
        return ['Perpinyà - Girona', 'Illes Balears', 'València', 'Tarragona', 'Lleida', 'Andorra', 'Barcelona'];
    }

    public function dashboardMapData(int $level): array
    {
        $towns = [
            1 => [
                'title' => 'Mapa Perpinyà - Girona',
                'list' => ['Perpinyà', 'Prada', 'Ceret', 'Argelers', 'Figueres', 'Girona'],
            ],
            2 => [
                'title' => 'Mapa ILLES BALEARS',
                'list' => ['Eivissa', 'Formentera', 'Cabrera', 'Menorca', 'Soller', 'Palma'],
            ],
            3 => [
                'title' => 'Mapa València',
                'list' => ['Ciutat de les ciènes', 'Museu Faller', 'Mercat de Colon', 'Porta de la Mar', 'Jardì botànic', 'El sìglo Bar', 'Estacia Renfe'],
            ],
            4 => [
                'title' => 'Mapa Tarragona',
                'list' => ['Ajuntement', 'Platja del Miracle', 'Amfiteatre', 'Circ Romà', 'Monument als Castellers', '6', 'Centre Comercial', 'Estació Autobuses'],
            ],
            5 => [
                'title' => 'Mapa Lleida',
                'list' => ['Seu Vella', "Centre d'Art La Panera", 'castell templer de Gardeny', 'Plaça dels Pagesos', "Camp d'Esports", 'Hospital Universitari', 'Mercat de Pardinyes', 'Parc dels Camps Elisis', 'Palau de la Paeria', 'Oficina de Correus'],
            ],
            6 => [
                'title' => 'Mapa Andorra',
                'list' => ["La Seu d'Ugell", 'Andorra la Vella', 'Font-Romeu', 'Puigcerdà', 'Núria', 'Prats de Mollo', 'Camprodon', 'Olot', 'Ripoll', 'Berga', 'Vic'],
            ],
            7 => [
                'title' => 'Mapa Barcelona',
                'list' => ['Estació de Sants', 'Mercat de Sant Antoni', 'Caixa Fórum', 'Casa Batlló', 'La Sagrada Familia', 'Plaça Catalunya', 'Palau de la música', 'Arc de Triumph', 'Platja de la Barceloneta', 'Parc Güell', 'Camp nou'],
            ],
        ];

        return $towns[$level] ?? $towns[1];
    }

    private function lastAdvancement(User $user): ?UserAdvancement
    {
        return UserAdvancement::where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();
    }

    private function normalizePosition(int $level, int $step): array
    {
        $maxOfLevels = $this->maxOfLevels();

        while ($level < 7 && $step > ($maxOfLevels[$level] ?? $step)) {
            $level++;
            $step = 1;
        }

        if ($level >= 7 && $step > ($maxOfLevels[7] ?? $step)) {
            $level = 7;
            $step = $maxOfLevels[7];
        }

        return [
            'level' => $level,
            'step' => $step,
        ];
    }

    private function maxOfLevels(): array
    {
        return config('max_of_levels', []);
    }
}
