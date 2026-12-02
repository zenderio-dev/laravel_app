<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlogAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = config('blog.admin_password');

        if (is_string($password) && $password !== '' && $request->getUser() === 'admin'
            && hash_equals($password, (string) $request->getPassword())) {
            return $next($request);
        }

        return response('Вход для редактора', 401, ['WWW-Authenticate' => 'Basic realm="Blog"']);
    }
}
