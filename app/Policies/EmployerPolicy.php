<?php

namespace App\Policies;

use App\Models\Employer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return false;
    }

    public function view(User $user, Employer $employer)
    {
        return false;
    }

    // Jeżeli juz użytkownik ma przypisanego "pracodawcę", to nie będize mógł stworzyć nowego pracodawcy.
    public function create(User $user): bool
    {
        return null === $user->employer;
    }

    public function update(User $user, Employer $employer)
    {
        return $employer->user_id === $user->id;
    }

    public function delete(User $user, Employer $employer)
    {
        return false;
    }

    public function restore(User $user, Employer $employer)
    {
        return false;
    }

    public function forceDelete(User $user, Employer $employer)
    {
        return false;
    }
}
