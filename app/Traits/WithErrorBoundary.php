<?php

namespace App\Traits;

use Throwable;
use Illuminate\Support\Facades\Log;

trait WithErrorBoundary
{
    public $hasError = false;
    public $errorMessage = '';
    public $errorDetails = '';

    public function bootWithErrorBoundary()
    {
        $this->handleErrors();
    }

    protected function handleErrors()
    {
        if (!method_exists($this, 'render')) {
            return;
        }

        $originalRender = [$this, 'render'];
        $this->render = function () use ($originalRender) {
            try {
                return $originalRender();
            } catch (Throwable $e) {
                $this->hasError = true;
                $this->errorMessage = $e->getMessage();
                $this->errorDetails = config('app.debug') ? $e->getTraceAsString() : '';
                
                Log::error('Component Error', [
                    'component' => get_class($this),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                return view('components.error-boundary', [
                    'message' => $this->errorMessage,
                    'details' => $this->errorDetails,
                ]);
            }
        };
    }
}
