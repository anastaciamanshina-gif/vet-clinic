<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем: есть ли в сессии флаг администратора?
        if (!session('is_admin')) {
            // Если нет — кидаем на логин с ошибкой
            return redirect('/login')->withErrors(['login' => 'Доступ запрещен. Вы не администратор.']);
        }

        // Если есть — пускаем дальше
        return $next($request);
    }
}
