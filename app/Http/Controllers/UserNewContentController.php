<?php

namespace App\Http\Controllers;

use App\Services\UserNewContentService;
use Illuminate\Http\Request;

class UserNewContentController extends Controller
{
    private $newContentService;

    public function __construct(UserNewContentService $newContentService)
    {
        $this->newContentService = $newContentService;
    }

    public function current(Request $request)
    {
        return $this->newContentService->getForUser($request->user());
    }
}
