<?php

namespace App\Notifications;

use App\Models\AbTest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class AbTestCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $abTest;
    protected $hasWinner;
    protected $winningVariant;
    protected $improvement;

    public function __construct(AbTest $abTest)
    {
        $this->abTest = $abTest;
        $this->hasWinner = false;
        
        // Find winning variant if exists
        $successMetricResults = $abTest->results()
            ->where('metric', $abTest->success_metric)
            ->where('confidence', '>=', $abTest->confidence_level)
            ->get();

        if ($successMetricResults->isNotEmpty()) {
            $this->winningVariant = $successMetricResults
                ->sortByDesc('improvement')
                ->first()
                ->variant;

            $this->hasWinner = true;
            $this->improvement = $successMetricResults
                ->where('variant_id', $this->winningVariant->id)
                ->first()
                ->improvement;
        }
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'slack'];
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->subject("A/B Test Completed: {$this->abTest->name}")
            ->greeting('Hello!')
            ->line("Your A/B test '{$this->abTest->name}' has completed.");

        if ($this->hasWinner) {
            $improvement = number_format($this->improvement * 100, 1);
            $message->line("🎉 We have a winner! The '{$this->winningVariant->name}' variant showed a {$improvement}% improvement.")
                   ->line("Statistical confidence: " . number_format($this->abTest->confidence_level * 100, 0) . "%");
        } else {
            $message->line("No statistically significant winner was found at the {$this->abTest->confidence_level * 100}% confidence level.");
        }

        return $message
            ->action('View Results', route('ab-tests.results', $this->abTest))
            ->line('Thank you for using our A/B testing platform!');
    }

    public function toSlack($notifiable)
    {
        $message = (new SlackMessage)
            ->from('A/B Testing Bot')
            ->to('#ab-testing')
            ->content("A/B Test Completed: {$this->abTest->name}");

        if ($this->hasWinner) {
            $improvement = number_format($this->improvement * 100, 1);
            $message->attachment(function ($attachment) use ($improvement) {
                $attachment
                    ->title('Test Results')
                    ->fields([
                        'Winner' => $this->winningVariant->name,
                        'Improvement' => "{$improvement}%",
                        'Confidence' => number_format($this->abTest->confidence_level * 100, 0) . '%',
                        'Success Metric' => ucwords(str_replace('_', ' ', $this->abTest->success_metric))
                    ])
                    ->color('good');
            });
        } else {
            $message->attachment(function ($attachment) {
                $attachment
                    ->title('Test Results')
                    ->content('No statistically significant winner was found.')
                    ->color('warning');
            });
        }

        return $message;
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => "A/B Test Completed: {$this->abTest->name}",
            'test_id' => $this->abTest->id,
            'has_winner' => $this->hasWinner,
            'winner_id' => $this->hasWinner ? $this->winningVariant->id : null,
            'improvement' => $this->hasWinner ? $this->improvement : null,
            'confidence_level' => $this->abTest->confidence_level
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'test_id' => $this->abTest->id,
            'test_name' => $this->abTest->name,
            'has_winner' => $this->hasWinner,
            'winner_id' => $this->hasWinner ? $this->winningVariant->id : null,
            'winner_name' => $this->hasWinner ? $this->winningVariant->name : null,
            'improvement' => $this->hasWinner ? $this->improvement : null,
            'confidence_level' => $this->abTest->confidence_level,
            'success_metric' => $this->abTest->success_metric
        ];
    }
}
