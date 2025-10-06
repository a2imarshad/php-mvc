<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    protected $cachedUser = null;

    public function check()
    {
        session()->checkInactivity();
        return session()->has('user');
    }

    public function id()
    {
        return $this->user()?->id;
    }

    public function nogaji()
    {
        return $this->user()?->nogaji;
    }

    public function user()
    {
        if ($this->cachedUser) {
            return $this->cachedUser;
        }

        if (! $this->check()) {
            return null;
        }

        return $this->cachedUser = User::with('staff.department', 'staff.position')
            ->where('nogaji', session()->get('user'))
            ->first();
    }

    public function attempt(array $credentials)
    {
        $user = User::where('nokp', $credentials['username'])->first();

        if ($user && password_verify($credentials['password'], $user->password)) {
            $this->login($user);
            return true;
        }

        return false;
    }

    public function login($user)
    {
        session()->put('user', $user->nogaji);
        session()->put('active_role', $user->role);

        session_regenerate_id(true);
        $this->cachedUser = $user;
    }

    public function logout(): void
    {
        session()->forget('user');
        session()->forget('active_role');
        session_unset();
        session_destroy();
        session_regenerate_id(true);
        $this->cachedUser = null;
    }

    public function activeRole(): string
    {
        $user = $this->user();
        if (! $user)
            return 'guest';

        if ($user->hasRole('kew') || $user->isSuperAdmin()) {
            return session()->get('active_role', 'kew');
        }

        return $user->role;
    }

    public function switchRole(string $role): void
    {
        $user = $this->user();

        if (! $user) {
            return;
        }

        if ($user->hasRole('kew') || $user->isSuperAdmin()) {

            if (in_array($role, ['user', 'kew'])) {
                session()->put('active_role', $role);
            }
        }
    }

    public function can(string $ability, $model = null): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        if ($model) {

            $class = is_string($model) ? $model : get_class($model);
            $policyClass = "\\App\\Policies\\".class_basename($class)."Policy";

            if (class_exists($policyClass)) {

                $policy = new $policyClass();

                if (method_exists($policy, $ability)) {

                    return is_string($model)
                        ? $policy->$ability($user) // ability tanpa instance
                        : $policy->$ability($user, $model); // ability dengan instance
                }
            }
        }

        return false;
    }
}
