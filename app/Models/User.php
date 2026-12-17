<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ADMIN_ROLES = ['Administrator', 'HR / Admin', 'Payroll Admin'];
    public const MANAGEMENT_ROLES = ['Management', 'HR'];
    public const ASSIGNABLE_ROLES = ['Administrator', 'HR / Admin', 'Payroll Admin', 'Management', 'HR', 'Employee'];

    protected $fillable = ['first_name', 'last_name', 'work_email', 'company_code', 'role', 'password', 'profile_photo_path'];
    protected $hidden = ['password', 'remember_token'];

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

   
    public function getNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getEmailAttribute(): string
    {
        return (string) $this->work_email;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true);
    }

    public function isHr(): bool
    {
        return $this->role === 'HR';
    }

    public function isManagement(): bool
    {
        return in_array($this->role, self::MANAGEMENT_ROLES, true);
    }

    public function homeRoute(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }

        return $this->isManagement() ? 'management.dashboard' : 'employee.dashboard';
    }

    /** Employee-role users always get an employee profile (self-healing). */
    public function ensureEmployeeProfile(): ?Employee
    {
        if ($this->employee) {
            return $this->employee;
        }
        if ($this->isAdmin() || $this->isManagement()) {
            return null;
        }
        return $this->employee()->create(['employee_code' => Employee::nextCode()]);
    }
}