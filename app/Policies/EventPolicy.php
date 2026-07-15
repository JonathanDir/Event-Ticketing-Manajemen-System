<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Semua user login boleh melihat dashboard event.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Semua user boleh melihat detail event.
     */
    public function view(?User $user, Event $event): bool
    {
        return true;
    }

    /**
     * Semua user login boleh membuat event.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Hanya pemilik event yang boleh edit.
     */
    public function update(User $user, Event $event): bool
    {
        return $user->id === $event->user_id;
    }

    /**
     * Hanya pemilik event yang boleh hapus.
     */
    public function delete(User $user, Event $event): bool
    {
        return $user->id === $event->user_id;
    }

    /**
     * Restore.
     */
    public function restore(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Force delete.
     */
    public function forceDelete(User $user, Event $event): bool
    {
        return false;
    }
}