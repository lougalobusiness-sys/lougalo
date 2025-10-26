<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PublicationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir la liste
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Publication $publication): bool
    {
        // Admin et Gestionnaire peuvent voir toutes les publications
        if (in_array($user->role, ['admin', 'gestionnaire'])) {
            return true;
        }

        // Vendeur peut voir seulement SES publications
        return $user->id === $publication->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Vendeur et Gestionnaire peuvent créer
        return in_array($user->role, ['vendeur', 'gestionnaire']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Publication $publication): bool
    {
        // Admin et Gestionnaire peuvent modifier TOUTES les publications
        if (in_array($user->role, ['admin', 'gestionnaire'])) {
            return true;
        }

        // Vendeur peut modifier seulement SES publications (et seulement si pending)
        if ($user->role === 'vendeur') {
            return $user->id === $publication->user_id 
                && in_array($publication->status, ['pending', 'rejected']);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Publication $publication): bool
    {
        // Admin et Gestionnaire peuvent supprimer n'importe quelle publication
        if (in_array($user->role, ['admin', 'gestionnaire'])) {
            return true;
        }

        // Vendeur peut supprimer seulement SES publications
        return $user->id === $publication->user_id;
    }

    /**
     * Determine whether the user can validate the model.
     */
    public function validate(User $user, Publication $publication): bool
    {
        // Seuls Admin et Gestionnaire peuvent valider
        return in_array($user->role, ['admin', 'gestionnaire']) 
            && $publication->status === 'pending';
    }

    /**
     * Determine whether the user can reject the model.
     */
    public function reject(User $user, Publication $publication): bool
    {
        // Seuls Admin et Gestionnaire peuvent rejeter
        return in_array($user->role, ['admin', 'gestionnaire']) 
            && $publication->status === 'pending';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Publication $publication): bool
    {
        // Seul Admin peut restaurer
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Publication $publication): bool
    {
        // Seul Admin peut supprimer définitivement
        return $user->role === 'admin';
    }
}
