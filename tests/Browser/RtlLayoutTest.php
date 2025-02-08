<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RtlLayoutTest extends DuskTestCase
{
    /** @test */
    public function it_displays_rtl_layout_for_arabic_locale()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/ar')
                   ->assertPresent('html[dir="rtl"]')
                   ->assertPresent('body.rtl');
                   
            // Test Modal RTL
            $browser->click('@open-modal-button')
                   ->waitFor('.modal')
                   ->assertPresent('.modal.rtl')
                   ->assertCssValue('.modal-content', 'margin-right', '0px')
                   ->click('@close-modal-button');
            
            // Test Dropdown RTL
            $browser->click('@dropdown-trigger')
                   ->waitFor('.dropdown-menu')
                   ->assertPresent('.dropdown-menu.rtl')
                   ->assertCssValue('.dropdown-menu', 'right', '0px')
                   ->click('@dropdown-trigger');
            
            // Test Table RTL
            $browser->assertPresent('table.rtl')
                   ->assertCssValue('th', 'text-align', 'right')
                   ->assertCssValue('td', 'text-align', 'right');
            
            // Test Pagination RTL
            $browser->assertPresent('.pagination.rtl')
                   ->assertSeeIn('.pagination', 'التالي')
                   ->assertSeeIn('.pagination', 'السابق');
            
            // Test Tooltip RTL
            $browser->mouseover('@tooltip-trigger')
                   ->waitFor('.tooltip')
                   ->assertPresent('.tooltip.rtl')
                   ->assertCssValue('.tooltip', 'text-align', 'right');
            
            // Test Chart RTL
            $browser->assertPresent('.chart-container[dir="rtl"]')
                   ->assertPresent('.chart-legend.rtl')
                   ->assertPresent('.chart-tooltip.rtl');
            
            // Test Form Elements RTL
            $browser->assertPresent('input[dir="rtl"]')
                   ->assertPresent('textarea[dir="rtl"]')
                   ->assertPresent('select[dir="rtl"]');
            
            // Test Navigation RTL
            $browser->assertPresent('nav.rtl')
                   ->assertCssValue('.nav-item', 'float', 'right');
            
            // Test Alerts RTL
            $browser->assertPresent('.alert.rtl')
                   ->assertCssValue('.alert', 'text-align', 'right');
            
            // Test Cards RTL
            $browser->assertPresent('.card.rtl')
                   ->assertCssValue('.card-header', 'text-align', 'right')
                   ->assertCssValue('.card-body', 'text-align', 'right');
        });
    }

    /** @test */
    public function it_displays_ltr_layout_for_english_locale()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/en')
                   ->assertPresent('html[dir="ltr"]')
                   ->assertMissing('body.rtl');
                   
            // Test Modal LTR
            $browser->click('@open-modal-button')
                   ->waitFor('.modal')
                   ->assertMissing('.modal.rtl')
                   ->assertCssValue('.modal-content', 'margin-left', '0px')
                   ->click('@close-modal-button');
            
            // Test Dropdown LTR
            $browser->click('@dropdown-trigger')
                   ->waitFor('.dropdown-menu')
                   ->assertMissing('.dropdown-menu.rtl')
                   ->assertCssValue('.dropdown-menu', 'left', '0px')
                   ->click('@dropdown-trigger');
            
            // Test Table LTR
            $browser->assertMissing('table.rtl')
                   ->assertCssValue('th', 'text-align', 'left')
                   ->assertCssValue('td', 'text-align', 'left');
            
            // Test Pagination LTR
            $browser->assertMissing('.pagination.rtl')
                   ->assertSeeIn('.pagination', 'Next')
                   ->assertSeeIn('.pagination', 'Previous');
            
            // Test Tooltip LTR
            $browser->mouseover('@tooltip-trigger')
                   ->waitFor('.tooltip')
                   ->assertMissing('.tooltip.rtl')
                   ->assertCssValue('.tooltip', 'text-align', 'left');
            
            // Test Chart LTR
            $browser->assertPresent('.chart-container[dir="ltr"]')
                   ->assertMissing('.chart-legend.rtl')
                   ->assertMissing('.chart-tooltip.rtl');
            
            // Test Form Elements LTR
            $browser->assertMissing('input[dir="rtl"]')
                   ->assertMissing('textarea[dir="rtl"]')
                   ->assertMissing('select[dir="rtl"]');
            
            // Test Navigation LTR
            $browser->assertMissing('nav.rtl')
                   ->assertCssValue('.nav-item', 'float', 'left');
            
            // Test Alerts LTR
            $browser->assertMissing('.alert.rtl')
                   ->assertCssValue('.alert', 'text-align', 'left');
            
            // Test Cards LTR
            $browser->assertMissing('.card.rtl')
                   ->assertCssValue('.card-header', 'text-align', 'left')
                   ->assertCssValue('.card-body', 'text-align', 'left');
        });
    }

    /** @test */
    public function it_maintains_rtl_layout_after_ajax_requests()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/ar')
                   ->assertPresent('html[dir="rtl"]')
                   ->click('@load-more-button')
                   ->waitFor('.new-content')
                   ->assertPresent('.new-content.rtl')
                   ->assertCssValue('.new-content', 'text-align', 'right');
        });
    }

    /** @test */
    public function it_properly_aligns_rtl_form_validation_messages()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/ar')
                   ->type('@name-input', '') // Trigger validation
                   ->press('@submit-button')
                   ->waitFor('.invalid-feedback')
                   ->assertPresent('.invalid-feedback.rtl')
                   ->assertCssValue('.invalid-feedback', 'text-align', 'right')
                   ->assertCssValue('.invalid-feedback', 'right', '0px');
        });
    }

    /** @test */
    public function it_properly_handles_rtl_text_input()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/ar')
                   ->type('@name-input', 'مرحبا بالعالم')
                   ->assertCssValue('@name-input', 'direction', 'rtl')
                   ->assertCssValue('@name-input', 'text-align', 'right');
        });
    }

    /** @test */
    public function it_properly_handles_bidirectional_text()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/locale/ar')
                   ->type('@mixed-input', 'Hello مرحبا 123 العالم')
                   ->assertCssValue('@mixed-input', 'direction', 'rtl')
                   ->assertPresent('[dir="auto"]');
        });
    }
}
