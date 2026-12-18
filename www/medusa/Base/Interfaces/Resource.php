<?php

namespace Medusa\Base\Interfaces;

use Medusa\Http\Request;

/**
 * CRUD
 */
interface Resource
{
    /**
     * GET /items
     *
     * @param Request $request
     */
    public static function index(Request $request);

    /**
     * GET /items/create
     */
    public static function create();

    /**
     * POST /items
     *
     * @param Request $request
     */
    public static function store(Request $request);

    /**
     * GET /items/{id}
     *
     * @param string|int $id
     */
    public static function show(string|int $id);

    /**
     * GET /items/{id}/edit
     *
     * @param string|int $id
     */
    public static function edit(string|int $id);

    /**
     * PUT/PATCH /items/{id}
     *
     * @param Request $request
     * @param string|int $id
     */
    public static function update(Request $request, string|int $id);

    /**
     * DELETE /items/{id}
     *
     * @param string|int $id
     */
    public static function destroy(string|int $id);
}
