<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\FiturCardResource;
use App\Models\FiturCard;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FiturCardController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        return FiturCardResource::collection(FiturCard::orderBy('urutan')->get());
    }
}