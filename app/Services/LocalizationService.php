<?php

namespace App\Services;

use Carbon\Carbon;
use NumberFormatter;

class LocalizationService
{
    private NumberFormatter $arabicFormatter;
    private NumberFormatter $englishFormatter;

    public function __construct()
    {
        $this->arabicFormatter = new NumberFormatter('ar', NumberFormatter::DECIMAL);
        $this->englishFormatter = new NumberFormatter('en', NumberFormatter::DECIMAL);
    }

    /**
     * Format a number based on the current locale
     */
    public function formatNumber(float|int $number, int $decimals = 0): string
    {
        $formatter = app()->getLocale() === 'ar' ? $this->arabicFormatter : $this->englishFormatter;
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);
        
        return $formatter->format($number);
    }

    /**
     * Format currency based on the current locale
     */
    public function formatCurrency(float|int $amount, string $currency = 'USD'): string
    {
        $formatter = new NumberFormatter(app()->getLocale(), NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }

    /**
     * Format a percentage based on the current locale
     */
    public function formatPercent(float $number, int $decimals = 0): string
    {
        $formatter = new NumberFormatter(app()->getLocale(), NumberFormatter::PERCENT);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $decimals);
        
        return $formatter->format($number);
    }

    /**
     * Convert Western Arabic numerals to Eastern Arabic numerals
     */
    public function toArabicNumerals(string $string): string
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        
        return str_replace($western, $eastern, $string);
    }

    /**
     * Convert Eastern Arabic numerals to Western Arabic numerals
     */
    public function toWesternNumerals(string $string): string
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        
        return str_replace($eastern, $western, $string);
    }

    /**
     * Format a date based on the current locale
     */
    public function formatDate(string|Carbon $date, string $format = 'long'): string
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $date->setLocale(app()->getLocale());
        
        return match ($format) {
            'short' => $date->isoFormat('L'),
            'long' => $date->isoFormat('LL'),
            'full' => $date->isoFormat('LLLL'),
            'relative' => $date->diffForHumans(),
            default => $date->format($format),
        };
    }

    /**
     * Format time based on the current locale
     */
    public function formatTime(string|Carbon $time, string $format = '24'): string
    {
        $time = $time instanceof Carbon ? $time : Carbon::parse($time);
        $time->setLocale(app()->getLocale());
        
        return match ($format) {
            '12' => $time->format('h:i A'),
            '24' => $time->format('H:i'),
            'full' => $time->isoFormat('LTS'),
            default => $time->format($format),
        };
    }

    /**
     * Format a date range based on the current locale
     */
    public function formatDateRange(Carbon $start, Carbon $end, string $format = 'long'): string
    {
        $start->setLocale(app()->getLocale());
        $end->setLocale(app()->getLocale());
        
        if ($start->isSameDay($end)) {
            return $this->formatDate($start, $format);
        }
        
        if ($start->isSameMonth($end)) {
            return match ($format) {
                'short' => "{$start->isoFormat('D')} - {$end->isoFormat('D MMM YYYY')}",
                'long' => "{$start->isoFormat('D')} - {$end->isoFormat('D MMMM YYYY')}",
                'full' => "{$start->isoFormat('dddd D')} - {$end->isoFormat('dddd D MMMM YYYY')}",
                default => "{$start->format($format)} - {$end->format($format)}",
            };
        }
        
        return match ($format) {
            'short' => "{$start->isoFormat('L')} - {$end->isoFormat('L')}",
            'long' => "{$start->isoFormat('LL')} - {$end->isoFormat('LL')}",
            'full' => "{$start->isoFormat('LLLL')} - {$end->isoFormat('LLLL')}",
            default => "{$start->format($format)} - {$end->format($format)}",
        };
    }

    /**
     * Get the appropriate time period greeting based on the current time and locale
     */
    public function getTimeGreeting(): string
    {
        $hour = Carbon::now()->hour;
        
        if (app()->getLocale() === 'ar') {
            return match (true) {
                $hour >= 5 && $hour < 12 => 'صباح الخير',
                $hour >= 12 && $hour < 17 => 'مساء الخير',
                $hour >= 17 && $hour < 20 => 'مساء الخير',
                default => 'مساء الخير',
            };
        }
        
        return match (true) {
            $hour >= 5 && $hour < 12 => 'Good morning',
            $hour >= 12 && $hour < 17 => 'Good afternoon',
            $hour >= 17 && $hour < 20 => 'Good evening',
            default => 'Good night',
        };
    }
}
