<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\BusinessIdea;
use App\Models\Comment;
use App\Models\Media;
use App\Models\Opportunity;
use App\Models\Photo;
use App\Models\Skill;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const TYPES = [
        'business-ideas' => [BusinessIdea::class, 'Business Ideas', 'bi-lightbulb-fill', 'success'],
        'skills' => [Skill::class, 'Skills', 'bi-mortarboard-fill', 'primary'],
        'opportunities' => [Opportunity::class, 'Opportunities', 'bi-rocket-takeoff-fill', 'warning'],
        'articles' => [Article::class, 'Articles', 'bi-journal-text', 'info'],
        'photos' => [Photo::class, 'Photos', 'bi-images', 'danger'],
        'videos' => [Video::class, 'Videos', 'bi-camera-video-fill', 'dark'],
    ];

    public function index()
    {
        $today = now()->toDateString();
        $cards = [];
        $sumViews = 0;
        $sumLikes = 0;
        $top = collect();
        $recent = collect();

        foreach (self::TYPES as $key => [$model, $label, $icon, $color]) {
            $total = $model::count();
            $published = $model::where('status', 'published')->count();
            $sumViews += (int) $model::sum('views_count');
            $sumLikes += (int) $model::sum('likes_count');
            $note = $published . ' published, ' . ($total - $published) . ' drafts';

            if ($key === 'opportunities') {
                $open = Opportunity::published()
                    ->where(fn ($q) => $q->whereNull('closes_at')->orWhere('closes_at', '>=', $today))
                    ->where(fn ($q) => $q->whereNull('opens_at')->orWhere('opens_at', '<=', $today))
                    ->count();
                $note = $open . ' open now, ' . ($total - $published) . ' drafts';
            }

            $cards[] = ['key' => $key, 'label' => $label, 'icon' => $icon, 'color' => $color, 'total' => $total, 'note' => $note, 'drafts' => $total - $published];

            foreach ($model::orderByDesc('views_count')->limit(5)->get(['id', 'title', 'views_count', 'likes_count']) as $m) {
                $top->push(['key' => $key, 'icon' => $icon, 'color' => $color, 'id' => $m->id, 'title' => $m->title, 'views' => (int) $m->views_count, 'likes' => (int) $m->likes_count]);
            }
            foreach ($model::latest()->limit(6)->get(['id', 'title', 'status', 'created_at']) as $m) {
                $recent->push(['key' => $key, 'label' => $label, 'icon' => $icon, 'color' => $color, 'id' => $m->id, 'title' => $m->title, 'status' => $m->status, 'at' => $m->created_at]);
            }
        }

        $top = $top->filter(fn ($t) => $t['views'] > 0)->sortByDesc('views')->take(6)->values();
        $recent = $recent->sortByDesc('at')->take(8)->values();

        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
        $views = DB::table('content_views')
            ->where('viewed_on', '>=', $days->first())
            ->selectRaw('viewed_on as d, count(*) as c')
            ->groupBy('viewed_on')
            ->pluck('c', 'd');
        $commentDays = Comment::where('created_at', '>=', $days->first() . ' 00:00:00')
            ->selectRaw('DATE(created_at) as d, count(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $chart = [
            'labels' => $days->map(fn ($d) => Carbon::parse($d)->format('d M'))->all(),
            'views' => $days->map(fn ($d) => (int) ($views[$d] ?? 0))->all(),
            'comments' => $days->map(fn ($d) => (int) ($commentDays[$d] ?? 0))->all(),
            'types' => ['labels' => collect($cards)->pluck('label')->all(), 'data' => collect($cards)->pluck('total')->all()],
        ];

        $engage = [
            ['Total views', $sumViews, 'bi-eye-fill', 'info'],
            ['Total likes', $sumLikes, 'bi-heart-fill', 'danger'],
            ['Comments', Comment::where('status', 'approved')->count(), 'bi-chat-dots-fill', 'warning'],
            ['Media files', Media::count(), 'bi-folder2-open', 'success'],
        ];

        $hour = (int) now()->format('G');

        return view('admin.dashboard', [
            'greeting' => $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening'),
            'cards' => $cards,
            'engage' => $engage,
            'chart' => $chart,
            'top' => $top,
            'recent' => $recent,
            'comments' => Comment::with('commentable')->latest()->limit(5)->get(),
            'reported' => Comment::where('is_reported', true)->count(),
        ]);
    }
}
