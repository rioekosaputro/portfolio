<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PortfolioController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::current();

        return view('portfolio', [
            'profile' => $profile,
            'experiences' => $this->sorted(Experience::class),
            'projects' => $this->sorted(Project::class),
            'skills' => $this->sorted(Skill::class),
            'educations' => $this->sorted(Education::class),
            'certificates' => $this->sorted(Certificate::class),
            'schema' => $this->structuredData($profile),
        ]);
    }

    /** @param class-string<Model> $model */
    private function sorted(string $model): Collection
    {
        return $model::query()->orderBy('sort_order')->orderBy('id')->get();
    }

    /** Data terstruktur Schema.org (Person) untuk mesin pencari. */
    private function structuredData(Profile $profile): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $profile->fullName(),
            'url' => rtrim(config('app.url'), '/').'/',
            'image' => $profile->photoUrl() ? url($profile->photoUrl()) : null,
            'description' => $profile->seo_description,
        ]);
    }
}
