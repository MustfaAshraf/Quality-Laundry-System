<?php

namespace App\Traits;

trait ApiResponseTrait
{
    /**
     * JSend Success response
     * Used when the API call is successful.
     */
    public function jsendSuccess($data = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $data
        ], $code);
    }

    /**
     * JSend Fail response
     * Used when there is a problem with the data submitted (e.g., validation).
     */
    public function jsendFail($data = null, $code = 422)
    {
        return response()->json([
            'status' => 'fail',
            'data'   => $data
        ], $code);
    }

    /**
     * JSend Error response
     * Used for exceptions, 404s, or server-side issues.
     */
    public function jsendError($message, $code = 500, $data = null)
    {
        $response = [
            'status'  => 'error',
            'message' => (string) $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }
}
