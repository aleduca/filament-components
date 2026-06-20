<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Livewire\WithPagination;
use Override;

class Dashboard extends Page
{
	use WithPagination;

	// protected string $view = 'filament.pages.dashboard';

	public int|string $perPage = 10;

	protected static ?int $navigationSort = -2;

	// protected static ?string $title = '';

	protected static string | BackedEnum | null $navigationIcon = Heroicon::Home;

	// public $posts;

	// public function mount()
	// {
	// 	$this->posts = Post::latest()->with('user.avatar')->paginate();
	// }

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

	#[Override]
	public function render(): View
	{
		$posts = Post::latest()->with('user.avatar')->simplePaginate($this->perPage);

		$statistics = [
			'users' => User::count(),
			'posts' => Post::count(),
			'categories' => Category::count(),
		];

		return view('filament.pages.dashboard', compact('posts', 'statistics'))->layout($this->getLayout());
	}
}
