<?php

namespace App\Exceptions;

use Exception;
use Modules\Core\Traits\ResponseMessage;
use Symfony\Component\HttpFoundation\Response;

class DeleteCommentException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: "You are Unauthorized to delete others comment",
            code: Response::HTTP_FORBIDDEN
        );
    }
}
