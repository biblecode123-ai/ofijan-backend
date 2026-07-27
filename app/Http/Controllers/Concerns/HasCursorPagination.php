<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait HasCursorPagination
{
    /**
     * Apply hybrid pagination: offset for shallow pages, cursor for deep pages.
     *
     * - If ?cursor= is provided, uses cursor pagination (O(1) per page, ideal for
     *   infinite scroll and deep pagination without performance degradation)
     * - If ?page= is provided and ≤ 20, uses offset pagination (backward compatible
     *   with existing frontend pagination controls)
     * - If ?page= > 20, auto-converts to cursor pagination to avoid the deep-offset
     *   performance penalty that causes 502 gateway timeouts.
     *
     * Cursor paginator response:
     *   meta.next_cursor / meta.prev_cursor  — encoded cursor strings for navigation
     *   meta.path / meta.per_page            — standard paginator fields
     *   links.next / links.prev              — full URLs with cursor params
     *
     * Offset paginator response (pages 1–20):
     *   meta.current_page / meta.last_page / meta.total  — standard paginator fields
     *   links.first / links.last / links.prev / links.next
     *
     * @param  mixed  $query  Eloquent or Query builder instance
     * @param  Request  $request
     * @param  int  $perPage
     * @param  string  $orderColumn  Must be unique for cursor stability (default: created_at)
     * @param  string  $orderDirection
     * @return mixed  LengthAwarePaginator|CursorPaginator
     */
    protected function paginateWithCursor(
        $query,
        Request $request,
        int $perPage,
        string $orderColumn = 'created_at',
        string $orderDirection = 'desc'
    ) {
        $query->orderBy($orderColumn, $orderDirection);

        // Explicit cursor parameter → client is already cursor-aware
        if ($request->has('cursor')) {
            return $query->cursorPaginate($perPage, ['*'], 'cursor', $request->cursor);
        }

        $page = (int) $request->input('page', 1);

        // Shallow pages → offset pagination (backward compatible)
        if ($page <= 20) {
            return $query->paginate($perPage, ['*'], 'page', $page);
        }

        // Deep page → auto-switch to cursor pagination
        // Frontend should use meta.next_cursor for subsequent requests
        return $query->cursorPaginate($perPage);
    }
}
