<?php

namespace App\Services;

use App\DAO\DAO;
use App\DAO\ThemeDAO;
use App\Http\Requests\ThemeRequest;
use App\Models\Theme;

class ThemeService
{
    protected ThemeDAO $themeDAO;

    public function __construct(ThemeDAO $themeDAO)
    {
        return $this->themeDAO = $themeDAO;
    }

    public static function creerUnTheme(ThemeRequest $request): Theme|null
    {
        $dao = new ThemeDAO();

        return $dao->create($request->validated());
    }

    public static function allThemes(){
        $dao = new ThemeDAO();
        return $dao->findAll();
    }

}
