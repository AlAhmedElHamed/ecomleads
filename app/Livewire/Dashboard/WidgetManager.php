<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Widget;
use Illuminate\Support\Facades\Auth;

class WidgetManager extends Component
{
    public $widgets = [];
    public $showCreateModal = false;
    public $showEditModal = false;
    public $selectedWidget = null;

    // Form Properties
    public $title;
    public $type;
    public $settings = [];
    public $position;
    public $isEnabled = true;

    protected $rules = [
        'title' => 'required|string|max:255',
        'type' => 'required|string|in:chart,stats,list,custom',
        'settings' => 'array',
        'position' => 'required|integer|min:0',
        'isEnabled' => 'boolean',
    ];

    public function mount()
    {
        $this->loadWidgets();
    }

    public function loadWidgets()
    {
        $this->widgets = Widget::where('team_id', Auth::user()->currentTeam->id)
            ->orderBy('position')
            ->get();
    }

    public function createWidget()
    {
        $this->validate();

        Widget::create([
            'team_id' => Auth::user()->currentTeam->id,
            'title' => $this->title,
            'type' => $this->type,
            'settings' => $this->settings,
            'position' => $this->position,
            'is_enabled' => $this->isEnabled,
        ]);

        $this->reset(['title', 'type', 'settings', 'position', 'isEnabled']);
        $this->showCreateModal = false;
        $this->loadWidgets();
        $this->dispatch('widget-created');
    }

    public function editWidget($widgetId)
    {
        $this->selectedWidget = Widget::findOrFail($widgetId);
        $this->title = $this->selectedWidget->title;
        $this->type = $this->selectedWidget->type;
        $this->settings = $this->selectedWidget->settings;
        $this->position = $this->selectedWidget->position;
        $this->isEnabled = $this->selectedWidget->is_enabled;
        $this->showEditModal = true;
    }

    public function updateWidget()
    {
        $this->validate();

        $this->selectedWidget->update([
            'title' => $this->title,
            'type' => $this->type,
            'settings' => $this->settings,
            'position' => $this->position,
            'is_enabled' => $this->isEnabled,
        ]);

        $this->reset(['title', 'type', 'settings', 'position', 'isEnabled', 'selectedWidget']);
        $this->showEditModal = false;
        $this->loadWidgets();
        $this->dispatch('widget-updated');
    }

    public function deleteWidget($widgetId)
    {
        Widget::findOrFail($widgetId)->delete();
        $this->loadWidgets();
        $this->dispatch('widget-deleted');
    }

    public function toggleWidget($widgetId)
    {
        $widget = Widget::findOrFail($widgetId);
        $widget->update(['is_enabled' => !$widget->is_enabled]);
        $this->loadWidgets();
        $this->dispatch('widget-toggled');
    }

    public function updateWidgetOrder($orderedIds)
    {
        foreach ($orderedIds as $position => $id) {
            Widget::where('id', $id)->update(['position' => $position]);
        }
        $this->loadWidgets();
        $this->dispatch('widget-order-updated');
    }

    public function render()
    {
        return view('livewire.dashboard.widget-manager');
    }
}
