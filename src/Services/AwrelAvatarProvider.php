<?php

namespace Khoirulaksara\Awrel\Services;

use Filament\AvatarProviders\UiAvatarsProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Khoirulaksara\Awrel\Helpers\UserPreferences;

class AwrelAvatarProvider extends UiAvatarsProvider
{
    public function get(Model|Authenticatable $record): string
    {
        $id = $record instanceof Authenticatable
            ? $record->getAuthIdentifier()
            : $record->getKey();

        if (is_numeric($id)) {
            $avatarUrl = UserPreferences::avatarUrl((int) $id);
            if ($avatarUrl !== null && $avatarUrl !== '') {
                return $avatarUrl;
            }
        }

        return parent::get($record);
    }
}
