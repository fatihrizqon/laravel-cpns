<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ImportBatch;

class NotificationController extends Controller
{
    /**
     * Tampilkan semua notifikasi import milik user yang login.
     */
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        
        // Mark semua native notification sebagai sudah dibaca
        auth()->user()->unreadNotifications->markAsRead();

        return view('dashboard.notifications.index', compact('notifications'));
    }

    /**
     * Detail satu batch import (error report).
     */
    public function show(string $batchId)
    {
        $batch = ImportBatch::where('batch_id', $batchId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $errors = $batch->errors()->paginate(50);

        // Tandai native notification terkait batch ini sebagai dibaca
        auth()->user()->unreadNotifications->filter(function($notif) use ($batchId) {
            return str_contains($notif->data['url'] ?? '', $batchId);
        })->markAsRead();

        return view('dashboard.notifications.show', compact('batch', 'errors'));
    }
}
