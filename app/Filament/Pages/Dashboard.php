<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Override;

class Dashboard extends Page
{
	use WithPagination;

	protected string $view = 'filament.pages.dashboard';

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
	public function getHeaderActions(): array
	{
		return [
			Action::make('Go to posts')
			->color('warning')
			->size('sm')
			->icon(Heroicon::PencilSquare)
			->url(fn () => route('filament.admin.blog.resources.posts.index')),
		];
	}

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

	public function someAction(int $id)
	{
		// sleep(5);

		return redirect()->to(PostResource::getUrl('view', ['record' => $id]));
	}

	public function viewPostAction():Action
	{
		return Action::make('viewPost')->color('warning')
		->size('xs')
		->icon(Heroicon::Eye)->action(function (array $arguments) {
			return redirect()->to(PostResource::getUrl('view', ['record' => $arguments['post']]));
		});
	}
	public function deletePostAction():Action
	{
		// sleep(5);

		return Action::make('deletePost')
		->requiresConfirmation()
		->visible(function () {
			return Auth::id() === 1;
		})
		->size('xs')
		->color('danger')
		->icon(Heroicon::Trash)->action(function (array $arguments) {
			$post = Post::find($arguments['post']);

			$post?->delete();
		});
	}

	#[Computed()]
	public function statistics()
	{
		return  [
			'users' => User::count(),
			'posts' => Post::count(),
			'categories' => Category::count(),
		];
	}

	#[Computed()]
	public function posts()
	{
		return Post::latest()->with('user.avatar')->simplePaginate($this->perPage);
	}

	// #[Override]
	// public function render(): View
	// {
	// 	$posts = Post::latest()->with('user.avatar')->simplePaginate($this->perPage);

	// 	$statistics = [
	// 		'users' => User::count(),
	// 		'posts' => Post::count(),
	// 		'categories' => Category::count(),
	// 	];

	// 	return view('filament.pages.dashboard', compact('posts', 'statistics'))->layout($this->getLayout());
	// }
}
