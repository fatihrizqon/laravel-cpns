<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ImportCompletedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public $batch;

    /**
     * Create a new notification instance.
     */
    public function __construct(\App\Models\ImportBatch $batch)
    {
        $this->batch = $batch;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $isFailed = $this->batch->status === 'failed';
        $hasErrors = $this->batch->error_rows > 0;
        $module = ucfirst($this->batch->module_name);
        $filename = $this->batch->original_filename ?: 'file';

        if ($isFailed) {
            $title = __('Import :module Failed', ['module' => $module]);
            $message = $hasErrors
                ? __('Import process for :filename failed with :count errors.', ['filename' => $filename, 'count' => $this->batch->error_rows])
                : __('Import process for :filename failed to complete.', ['filename' => $filename]);
            $icon = 'alert-triangle';
            $iconColor = 'red';
        } elseif ($hasErrors) {
            $title = __('Import :module Completed with Warnings', ['module' => $module]);
            $message = __('Import for :filename finished with :success succeeded and :error failed.', [
                'filename' => $filename,
                'success' => $this->batch->success_rows,
                'error' => $this->batch->error_rows,
            ]);
            $icon = 'alert-triangle';
            $iconColor = 'yellow';
        } else {
            $title = __('Import :module Completed', ['module' => $module]);
            $message = __('Import process for :filename has finished successfully (:count rows).', [
                'filename' => $filename,
                'count' => $this->batch->success_rows,
            ]);
            $icon = 'check';
            $iconColor = 'green';
        }

        return [
            'title'        => $title,
            'message'      => $message,
            'icon'         => $icon,
            'icon_color'   => $iconColor,
            'url'          => route('notifications.show', $this->batch->batch_id, false),
            'success_rows' => $this->batch->success_rows,
            'error_rows'   => $this->batch->error_rows,
            'status'       => $this->batch->status,
        ];
    }
}
