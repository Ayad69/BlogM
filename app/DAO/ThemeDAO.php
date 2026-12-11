<?php

namespace App\DAO;

use App\Models\Theme;

class ThemeDAO implements DAO
{

    /**
     * @implements DAO<Theme>
     */

    public function create($entity) : Theme
    {
        $theme = new Theme();
        $theme->libTheme = $entity['libTheme'];
        $theme->save();
        return $theme;
    }

    public function findById(int $id) : Theme|null
    {
        $theme = Theme::find($id);
        return $theme;
    }

    public function findAll(): array
    {
        $themes = Theme::all()->toArray();
        return $themes;
    }

    public function delete(int $id): bool
    {
        return Theme::destroy($id);
    }

    public function update(int $id, array $data): Theme
    {
        $theme = Theme::find($id);
        $theme->libTheme = $data['libTheme'];
        $theme->save();
        return $theme;
    }
}
