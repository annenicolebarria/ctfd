<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\JobOrder;

class TimeCalculator extends Component
{
    public $jobOrderId;
    public $jobOrder;

    // Existing fields
    public $averageProcessingTime = 30; // minutes per stage
    public $totalJobsInQueue = 0;
    public $estimatedHours = 0;
    public $estimatedMinutes = 0;

    // 🆕 New fields for manual time entry
    public $fabrication_mins;
    public $packaging_mins;
    public $quality_check_mins;
    public $labeling_mins;

    public function mount($jobOrderId)
    {
        $this->jobOrderId = $jobOrderId;
        $this->jobOrder = JobOrder::find($jobOrderId);

        // Pre-fill time values if already saved
        if ($this->jobOrder) {
            $this->fabrication_mins = $this->jobOrder->fabrication_mins;
            $this->packaging_mins = $this->jobOrder->packaging_mins;
            $this->quality_check_mins = $this->jobOrder->quality_check_mins;
            $this->labeling_mins = $this->jobOrder->labeling_mins;
        }

        // Count jobs still in progress (excluding this one)
        $this->totalJobsInQueue = JobOrder::where('status', 'in_progress')
            ->where('id', '!=', $jobOrderId)
            ->count();

        $this->calculateCompletionTime();
    }

    public function calculateCompletionTime()
    {
        // Estimate total based on queue (unchanged)
        $minutes = ($this->totalJobsInQueue + 1) * ($this->averageProcessingTime * 5);

        $this->estimatedHours = floor($minutes / 60);
        $this->estimatedMinutes = $minutes % 60;
    }

    public function recalculate()
    {
        $this->calculateCompletionTime();
    }

    // 🆕 Save actual time breakdown into job_orders table
    public function saveTime()
    {
        $this->validate([
            'fabrication_mins' => 'required|integer|min:0',
            'packaging_mins' => 'required|integer|min:0',
            'quality_check_mins' => 'required|integer|min:0',
            'labeling_mins' => 'required|integer|min:0',
        ]);

        $totalTime = $this->fabrication_mins + $this->packaging_mins + $this->quality_check_mins + $this->labeling_mins;

        $jobOrder = JobOrder::find($this->jobOrderId);

        if ($jobOrder) {
            $jobOrder->update([
                'fabrication_mins' => $this->fabrication_mins,
                'packaging_mins' => $this->packaging_mins,
                'quality_check_mins' => $this->quality_check_mins,
                'labeling_mins' => $this->labeling_mins,
                'total_time' => $totalTime,
            ]);

            $this->dispatch('timeUpdated');
            session()->flash('success', 'Production times saved successfully!');
        }
    }

    public function render()
    {
        return view('livewire.admin.time-calculator', [
            'jobOrder' => $this->jobOrder,
        ]);
    }
}
