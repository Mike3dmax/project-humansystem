<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait AjaxResponse
{
    protected function jsonOrRedirect(Request $request, string $message, ?string $redirect = null, bool $reload = false, bool $reset = false): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'message' => $message,
                'redirect' => $redirect,
                'reload' => $reload,
                'reset' => $reset,
            ]);
        }

        if ($redirect) {
            return redirect()->to($redirect)->with('success', $message);
        }

        return back()->with('success', $message);
    }

    protected function jsonError(Request $request, string $message, int $status = 422): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
