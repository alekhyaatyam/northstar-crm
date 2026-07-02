<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'metrics' => [
            [
                'label' => 'Monthly recurring revenue',
                'value' => '$284.6K',
                'change' => '+12.8%',
                'trend' => 'up',
                'detail' => 'Net expansion from 38 upgraded workspaces',
            ],
            [
                'label' => 'Active customers',
                'value' => '8,429',
                'change' => '+7.1%',
                'trend' => 'up',
                'detail' => '621 accounts active in the last 24 hours',
            ],
            [
                'label' => 'Gross churn',
                'value' => '2.4%',
                'change' => '-0.6%',
                'trend' => 'down',
                'detail' => 'At-risk enterprise accounts dropped this week',
            ],
            [
                'label' => 'Trial conversion',
                'value' => '18.9%',
                'change' => '+3.2%',
                'trend' => 'up',
                'detail' => 'Product-led signups are outperforming target',
            ],
        ],
        'revenueSeries' => [42, 48, 45, 58, 64, 61, 73, 78, 83, 91, 96, 108],
        'pipelineSeries' => [18, 24, 21, 34, 31, 42, 39, 48, 46, 57, 62, 69],
        'accounts' => [
            ['name' => 'Northstar Labs', 'plan' => 'Enterprise', 'owner' => 'Maya Patel', 'mrr' => '$28,400', 'health' => 'Healthy', 'lastActive' => '8 min ago'],
            ['name' => 'Acme Cloud', 'plan' => 'Scale', 'owner' => 'Elliot Chen', 'mrr' => '$18,950', 'health' => 'Expansion', 'lastActive' => '21 min ago'],
            ['name' => 'Brightdesk', 'plan' => 'Business', 'owner' => 'Nora Singh', 'mrr' => '$12,600', 'health' => 'Watch', 'lastActive' => '1 hr ago'],
            ['name' => 'Mercury Works', 'plan' => 'Enterprise', 'owner' => 'Theo Martin', 'mrr' => '$31,200', 'health' => 'Healthy', 'lastActive' => '2 hrs ago'],
            ['name' => 'Signal Grove', 'plan' => 'Scale', 'owner' => 'Lena Brooks', 'mrr' => '$16,780', 'health' => 'Onboarding', 'lastActive' => 'Today'],
        ],
        'channels' => [
            ['name' => 'Product-led', 'value' => 42, 'amount' => '$119K'],
            ['name' => 'Sales assisted', 'value' => 31, 'amount' => '$88K'],
            ['name' => 'Partners', 'value' => 17, 'amount' => '$48K'],
            ['name' => 'Expansion', 'value' => 10, 'amount' => '$29K'],
        ],
        'activity' => [
            ['title' => 'Enterprise renewal closed', 'meta' => 'Northstar Labs renewed a 14-seat contract', 'time' => '12m'],
            ['title' => 'Usage alert resolved', 'meta' => 'Brightdesk API errors returned to baseline', 'time' => '34m'],
            ['title' => 'New expansion signal', 'meta' => 'Acme Cloud invited 19 teammates this week', 'time' => '1h'],
            ['title' => 'Trial milestone reached', 'meta' => 'Signal Grove completed workspace setup', 'time' => '3h'],
        ],
        'tasks' => [
            ['label' => 'Review watch-list accounts', 'due' => 'Today', 'done' => false],
            ['label' => 'Approve Q3 lifecycle campaign', 'due' => 'Tomorrow', 'done' => false],
            ['label' => 'Publish enterprise ROI deck', 'due' => 'Friday', 'done' => true],
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/accounts', function () {
    return Inertia::render('Accounts', [
        'accounts' => [
            ['name' => 'Northstar Labs', 'plan' => 'Enterprise', 'owner' => 'Maya Patel', 'mrr' => '$28,400', 'health' => 'Healthy', 'renewal' => 'Aug 14', 'users' => 142],
            ['name' => 'Acme Cloud', 'plan' => 'Scale', 'owner' => 'Elliot Chen', 'mrr' => '$18,950', 'health' => 'Expansion', 'renewal' => 'Sep 02', 'users' => 89],
            ['name' => 'Brightdesk', 'plan' => 'Business', 'owner' => 'Nora Singh', 'mrr' => '$12,600', 'health' => 'Watch', 'renewal' => 'Jul 29', 'users' => 54],
            ['name' => 'Mercury Works', 'plan' => 'Enterprise', 'owner' => 'Theo Martin', 'mrr' => '$31,200', 'health' => 'Healthy', 'renewal' => 'Oct 11', 'users' => 176],
            ['name' => 'Signal Grove', 'plan' => 'Scale', 'owner' => 'Lena Brooks', 'mrr' => '$16,780', 'health' => 'Onboarding', 'renewal' => 'Nov 08', 'users' => 63],
            ['name' => 'Atlas Finance', 'plan' => 'Business', 'owner' => 'Maya Patel', 'mrr' => '$9,420', 'health' => 'Healthy', 'renewal' => 'Dec 03', 'users' => 37],
        ],
    ]);
})->middleware(['auth', 'verified'])->name('accounts');

Route::get('/analytics', function () {
    return Inertia::render('Analytics', [
        'segments' => [
            ['name' => 'Enterprise', 'revenue' => '$148K', 'growth' => '+18.4%', 'share' => 52],
            ['name' => 'Scale', 'revenue' => '$91K', 'growth' => '+9.7%', 'share' => 32],
            ['name' => 'Business', 'revenue' => '$45K', 'growth' => '+4.1%', 'share' => 16],
        ],
        'cohorts' => [
            ['month' => 'Jan', 'retention' => 96, 'expansion' => 22],
            ['month' => 'Feb', 'retention' => 94, 'expansion' => 18],
            ['month' => 'Mar', 'retention' => 97, 'expansion' => 26],
            ['month' => 'Apr', 'retention' => 95, 'expansion' => 21],
            ['month' => 'May', 'retention' => 98, 'expansion' => 31],
            ['month' => 'Jun', 'retention' => 97, 'expansion' => 29],
        ],
    ]);
})->middleware(['auth', 'verified'])->name('analytics');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
