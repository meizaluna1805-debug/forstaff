<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class WebsiteContent extends Widget
{
    protected static ?int $sort = -8;

    protected string $view = 'filament.widgets.website-content';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'sections' => [
                [
                    'title' => 'Home',
                    'description' => 'Kelola Solusi HR di halaman beranda.',
                    'icon' => Heroicon::OutlinedHome,
                    'url' => HrSolutionResource::getUrl('index'),
                ],
                [
                    'title' => 'Tentang Kami',
                    'description' => 'Kelola profil dan informasi perusahaan.',
                    'icon' => Heroicon::OutlinedInformationCircle,
                    'url' => null,
                ],
                [
                    'title' => 'Fitur',
                    'description' => 'Kelola data fitur dan fitur lainnya.',
                    'icon' => Heroicon::OutlinedCube,
                    'url' => null,
                ],
                [
                    'title' => 'Portofolio',
                    'description' => 'Kelola klien dan portofolio.',
                    'icon' => Heroicon::OutlinedCalendarDays,
                    'url' => null,
                ],
                [
                    'title' => 'Blog',
                    'description' => 'Kelola artikel dan kategori.',
                    'icon' => Heroicon::OutlinedDocumentText,
                    'url' => null,
                ],
                [
                    'title' => 'Harga & Paket',
                    'description' => 'Kelola paket layanan dan harga.',
                    'icon' => Heroicon::OutlinedTag,
                    'url' => null,
                ],
                [
                    'title' => 'Kontak',
                    'description' => 'Kelola informasi kontak website.',
                    'icon' => Heroicon::OutlinedEnvelope,
                    'url' => null,
                ],
            ],
        ];
    }
}