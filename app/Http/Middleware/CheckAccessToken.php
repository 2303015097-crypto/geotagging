protected $routeMiddleware = [
    // ...
    'auth.token' => \App\Http\Middleware\CheckAccessToken::class,
];
