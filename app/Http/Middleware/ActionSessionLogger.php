<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SessionActivity;
use Throwable;

class ActionSessionLogger
{
	/**
	 * Maksimum jumlah entri aksi yang disimpan di session.
	 */
	protected int $maxEntries = 50;

	/**
	 * Log setiap request terotentikasi ke dalam session.
	 */
	public function handle(Request $request, Closure $next)
	{
		$response = $next($request);

		$route = $request->route();
		if (!$route) {
			return $response;
		}

		$user = Auth::user();
		$routeName = $route->getName();
		$actionName = method_exists($route, 'getActionName') ? $route->getActionName() : null;

		$entry = [
			'time' => now()->toDateTimeString(),
			'method' => $request->method(),
			'url' => $request->fullUrl(),
			'route_name' => $routeName,
			'action' => $actionName,
			'status' => $response->getStatusCode(),
			'user_id' => $user?->id,
			'ip' => $request->ip(),
			'user_agent' => substr((string)$request->userAgent(), 0, 255),
			'params' => $this->sanitizePayload($request->all()),
		];

		$actions = $request->session()->get('session_actions', []);
		$actions[] = $entry;

		if (count($actions) > $this->maxEntries) {
			$actions = array_slice($actions, -$this->maxEntries);
		}

		$request->session()->put('session_actions', $actions);

		// Simpan juga ke database (tabel session_activities)
		try {
			SessionActivity::create([
				'session_id' => $request->session()->getId(),
				'user_id' => $user?->id,
				'method' => $request->method(),
				'url' => $request->fullUrl(),
				'route_name' => $routeName,
				'action' => $actionName,
				'status' => $response->getStatusCode(),
				'ip' => $request->ip(),
				'user_agent' => substr((string)$request->userAgent(), 0, 255),
				'params' => $entry['params'],
			]);
		} catch (Throwable $e) {
			logger()->warning('Gagal menyimpan session activity', ['error' => $e->getMessage()]);
		}

		return $response;
	}

	/**
	 * Masking nilai sensitif pada payload request.
	 */
	protected function sanitizePayload(array $payload): array
	{
		$sensitiveKeys = ['password', 'password_confirmation', '_token', 'token', 'current_password', 'new_password'];
		$sanitized = [];

		foreach ($payload as $key => $value) {
			if (in_array((string)$key, $sensitiveKeys, true)) {
				$sanitized[$key] = '******';
				continue;
			}
			$sanitized[$key] = is_array($value) ? $this->sanitizePayload($value) : $value;
		}

		return $sanitized;
	}
}


