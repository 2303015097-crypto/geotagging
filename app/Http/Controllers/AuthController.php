<?php
namespace App\Http\Controllers;

use Laravel\Passport\Http\Controllers\AccessTokenController;
use Psr\Http\Message\ServerRequestInterface;

class AuthController extends Controller
{
    protected $accessTokenController;

    public function __construct(AccessTokenController $accessTokenController)
    {
        $this->accessTokenController = $accessTokenController;
    }

    // Terima PSR-7 request dan teruskan ke Passport
    public function issueToken(ServerRequestInterface $request)
    {
        return $this->accessTokenController->issueToken($request);
    }
}
