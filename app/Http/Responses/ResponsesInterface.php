<?php

/**
 * Created by PhpStorm.
 * User: hassan alaa
 * Date: 5/30/20
 * Time: 6:14 AM
 */

namespace App\Http\Responses;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ResponsesInterface
{

    /**
     * Respond with a validation error.
     *
     * @param $errors
     * @param null $customCode
     *
     * @return mixed
     */
    public function respondWithValidationError($errors, $customCode = 0);

    /**
     * Respond with a not found error.
     *
     * @param string $message
     *
     * @return mixed
     */
    public function respondNotFound(string $message = 'Not Found!');

    /**
     * Respond with an internal error.
     *
     * @param string $message
     *
     * @return mixed
     */
    public function respondInternalError(string $message = 'Internal Server Error!');

    /**
     * Respond with an authorization error.
     *
     * @param string $message
     *
     * @return mixed
     */
    public function respondAuthorizationError(string $message = 'You don\'t have the rights to access this resource.');

    /**
     * Respond with an authentication error.
     *
     * @param string $message
     *
     * @return mixed
     */
    public function respondAuthenticationError(string $message = 'Forbidden!');

    /**
     * Respond with a created resource.
     *
     * @param string $message
     *
     * @return mixed
     */
    public function respondCreated(string $message = 'Resource created successfully!');

    /**
     * Respond with generic error.
     *
     * @param $message
     * @param null $customCode
     *
     * @return mixed
     */
    public function respondWithError($message, $customCode = 0);

    /**
     * Respond with a message showing that the desired resource has been deleted successfully.
     *
     * @param string $resourceName
     *
     * @return mixed
     */
    public function respondWithResourceDeletedSuccessfully(string $resourceName);

    /**
     * Respond with paginated data.
     *
     * @param LengthAwarePaginator $items
     * @param $data
     *
     * @return mixed
     */
    public function respondWithPagination(LengthAwarePaginator $items, $data);

    /**
     * Respond with data.
     *
     * @param $data
     *
     * @return mixed
     */
    public function respond($data);

    /**
     * Set the status code for the response.
     *
     * @param int $statusCode
     * @return $this
     */
    public function setStatusCode($statusCode);
}
