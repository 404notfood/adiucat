<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNewContent;

class UserNewContentService
{
    public function getForUser(User $user): UserNewContent
    {
        return UserNewContent::firstOrCreate(
            ['user_id' => $user->id],
            [
                'escoltar' => false,
                'veure' => false,
                'mapa' => false,
                'bonus' => false,
            ]
        );
    }

    public function markFromRoute(User $user, ?string $route): void
    {
        $field = $this->fieldFromRoute($route);

        if ($field === null) {
            return;
        }

        $this->setFlag($user, $field, true);
    }

    public function clearEscoltar(User $user): void
    {
        $this->setFlag($user, 'escoltar', false);
    }

    public function clearVeure(User $user): void
    {
        $this->setFlag($user, 'veure', false);
    }

    public function clearMapa(User $user): void
    {
        $this->setFlag($user, 'mapa', false);
    }

    public function clearBonus(User $user): void
    {
        $this->setFlag($user, 'bonus', false);
    }

    private function setFlag(User $user, string $field, bool $value): void
    {
        $newContent = $this->getForUser($user);
        $newContent->{$field} = $value;
        $newContent->save();
    }

    private function fieldFromRoute(?string $route): ?string
    {
        switch ($route) {
            case '/e':
                return 'escoltar';
            case '/v':
                return 'veure';
            case '/m':
                return 'mapa';
            case '/b':
                return 'bonus';
            default:
                return null;
        }
    }
}
