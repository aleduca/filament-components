<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class Dashboard extends Page
{
	protected string $view = 'filament.pages.dashboard';

	protected static ?int $navigationSort = -2;

	// protected static ?string $title = '';

	protected static string | BackedEnum | null $navigationIcon = Heroicon::Home;

	#[Override]
	public static function getNavigationLabel(): string
	{
		return __('sidebar.dashboard');
	}

	#[Override]
	public function getTitle(): string|Htmlable
	{
		return __('pages.dashboard.title');
	}

	#[Override]
	public function getSubheading(): string|Htmlable|null
	{
		return __('pages.dashboard.subheading');
	}
}
