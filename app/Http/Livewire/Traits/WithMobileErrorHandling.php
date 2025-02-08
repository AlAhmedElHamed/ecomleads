<?php

namespace App\Http\Livewire\Traits;

use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

trait WithMobileErrorHandling
{
    public $error = null;
    public $warning = null;

    protected function handleException(Exception $e): void
    {
        logger()->error($e->getMessage(), [
            'exception' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        if ($e instanceof ValidationException) {
            $this->error = [
                'title' => 'Validation Error',
                'message' => collect($e->errors())->first()[0]
            ];
        } elseif ($e instanceof QueryException) {
            $this->error = [
                'title' => 'Database Error',
                'message' => 'There was an error processing your request. Please try again.'
            ];
        } elseif ($e instanceof HttpException) {
            $this->error = [
                'title' => 'Error ' . $e->getStatusCode(),
                'message' => $e->getMessage() ?: 'There was an error processing your request.'
            ];
        } else {
            $this->error = [
                'title' => 'Error',
                'message' => config('app.debug') 
                    ? $e->getMessage() 
                    : 'An unexpected error occurred. Please try again.'
            ];
        }
    }

    protected function clearErrors(): void
    {
        $this->error = null;
        $this->warning = null;
        $this->resetErrorBag();
        $this->resetValidation();
    }

    protected function setWarning(string $title, string $message): void
    {
        $this->warning = [
            'title' => $title,
            'message' => $message
        ];
    }

    protected function wrapAction(callable $action): void
    {
        try {
            $this->clearErrors();
            $action();
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    protected function wrapQuery(callable $query, $default = null)
    {
        try {
            return $query();
        } catch (Exception $e) {
            $this->handleException($e);
            return $default;
        }
    }

    public function getErrorComponent(): string
    {
        if ($this->error) {
            return view('components.mobile-error', [
                'type' => 'error',
                'title' => $this->error['title'],
                'message' => $this->error['message']
            ])->render();
        }

        if ($this->warning) {
            return view('components.mobile-error', [
                'type' => 'warning',
                'title' => $this->warning['title'],
                'message' => $this->warning['message']
            ])->render();
        }

        return '';
    }
}
