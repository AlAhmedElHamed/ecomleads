<?php

namespace Tests\Unit\Services;

use App\Services\LocalizationService;
use Carbon\Carbon;
use Tests\TestCase;

class LocalizationServiceTest extends TestCase
{
    private LocalizationService $localizationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->localizationService = new LocalizationService();
    }

    /** @test */
    public function it_formats_numbers_in_arabic()
    {
        app()->setLocale('ar');
        
        $this->assertEquals('١٢٣', $this->localizationService->formatNumber(123));
        $this->assertEquals('١٬٢٣٤', $this->localizationService->formatNumber(1234));
        $this->assertEquals('١٢٬٣٤٥', $this->localizationService->formatNumber(12345));
        $this->assertEquals('١٢٣٬٤٥٦', $this->localizationService->formatNumber(123456));
    }

    /** @test */
    public function it_formats_numbers_in_english()
    {
        app()->setLocale('en');
        
        $this->assertEquals('123', $this->localizationService->formatNumber(123));
        $this->assertEquals('1,234', $this->localizationService->formatNumber(1234));
        $this->assertEquals('12,345', $this->localizationService->formatNumber(12345));
        $this->assertEquals('123,456', $this->localizationService->formatNumber(123456));
    }

    /** @test */
    public function it_formats_currency_in_arabic()
    {
        app()->setLocale('ar');
        
        $this->assertEquals('١٢٣٫٠٠ د.إ.', $this->localizationService->formatCurrency(123, 'AED'));
        $this->assertEquals('١٬٢٣٤٫٠٠ د.إ.', $this->localizationService->formatCurrency(1234, 'AED'));
    }

    /** @test */
    public function it_formats_currency_in_english()
    {
        app()->setLocale('en');
        
        $this->assertEquals('AED 123.00', $this->localizationService->formatCurrency(123, 'AED'));
        $this->assertEquals('AED 1,234.00', $this->localizationService->formatCurrency(1234, 'AED'));
    }

    /** @test */
    public function it_formats_percentages_in_arabic()
    {
        app()->setLocale('ar');
        
        $this->assertEquals('٥٠٪', $this->localizationService->formatPercent(0.5));
        $this->assertEquals('١٠٠٪', $this->localizationService->formatPercent(1));
    }

    /** @test */
    public function it_formats_percentages_in_english()
    {
        app()->setLocale('en');
        
        $this->assertEquals('50%', $this->localizationService->formatPercent(0.5));
        $this->assertEquals('100%', $this->localizationService->formatPercent(1));
    }

    /** @test */
    public function it_converts_to_arabic_numerals()
    {
        $this->assertEquals('١٢٣', $this->localizationService->toArabicNumerals('123'));
        $this->assertEquals('٤٥٦', $this->localizationService->toArabicNumerals('456'));
    }

    /** @test */
    public function it_converts_to_western_numerals()
    {
        $this->assertEquals('123', $this->localizationService->toWesternNumerals('١٢٣'));
        $this->assertEquals('456', $this->localizationService->toWesternNumerals('٤٥٦'));
    }

    /** @test */
    public function it_formats_dates_in_arabic()
    {
        app()->setLocale('ar');
        $date = Carbon::create(2025, 1, 20);
        
        $this->assertEquals('٢٠/١/٢٠٢٥', $this->localizationService->formatDate($date, 'short'));
        $this->assertEquals('٢٠ يناير ٢٠٢٥', $this->localizationService->formatDate($date, 'long'));
    }

    /** @test */
    public function it_formats_dates_in_english()
    {
        app()->setLocale('en');
        $date = Carbon::create(2025, 1, 20);
        
        $this->assertEquals('1/20/2025', $this->localizationService->formatDate($date, 'short'));
        $this->assertEquals('January 20, 2025', $this->localizationService->formatDate($date, 'long'));
    }

    /** @test */
    public function it_formats_time_in_arabic()
    {
        app()->setLocale('ar');
        $time = Carbon::create(2025, 1, 20, 14, 30);
        
        $this->assertEquals('١٤:٣٠', $this->localizationService->formatTime($time, '24'));
        $this->assertEquals('٠٢:٣٠ م', $this->localizationService->formatTime($time, '12'));
    }

    /** @test */
    public function it_formats_time_in_english()
    {
        app()->setLocale('en');
        $time = Carbon::create(2025, 1, 20, 14, 30);
        
        $this->assertEquals('14:30', $this->localizationService->formatTime($time, '24'));
        $this->assertEquals('2:30 PM', $this->localizationService->formatTime($time, '12'));
    }

    /** @test */
    public function it_formats_date_ranges_in_arabic()
    {
        app()->setLocale('ar');
        $start = Carbon::create(2025, 1, 20);
        $end = Carbon::create(2025, 1, 25);
        
        $this->assertEquals('٢٠ - ٢٥ يناير ٢٠٢٥', $this->localizationService->formatDateRange($start, $end, 'long'));
    }

    /** @test */
    public function it_formats_date_ranges_in_english()
    {
        app()->setLocale('en');
        $start = Carbon::create(2025, 1, 20);
        $end = Carbon::create(2025, 1, 25);
        
        $this->assertEquals('20 - 25 January 2025', $this->localizationService->formatDateRange($start, $end, 'long'));
    }

    /** @test */
    public function it_returns_appropriate_time_greeting_in_arabic()
    {
        app()->setLocale('ar');
        
        // Morning
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 8, 0));
        $this->assertEquals('صباح الخير', $this->localizationService->getTimeGreeting());
        
        // Afternoon
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 14, 0));
        $this->assertEquals('مساء الخير', $this->localizationService->getTimeGreeting());
        
        // Evening
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 18, 0));
        $this->assertEquals('مساء الخير', $this->localizationService->getTimeGreeting());
    }

    /** @test */
    public function it_returns_appropriate_time_greeting_in_english()
    {
        app()->setLocale('en');
        
        // Morning
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 8, 0));
        $this->assertEquals('Good morning', $this->localizationService->getTimeGreeting());
        
        // Afternoon
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 14, 0));
        $this->assertEquals('Good afternoon', $this->localizationService->getTimeGreeting());
        
        // Evening
        Carbon::setTestNow(Carbon::create(2025, 1, 20, 18, 0));
        $this->assertEquals('Good evening', $this->localizationService->getTimeGreeting());
    }
}
