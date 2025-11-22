<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    public static array $experinece = ['entry', 'intermediate', 'senior'];
    public static array $category = ['IT','Finance', 'Sales', 'Marketing'] ;
    protected $fillable = [
        'title','location','salary','description','experience','category',
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function hasUserApplied(Authenticatable|User|int $user): bool
    {
        return $this->where('id', $this->id) //Sprawdzamy czy jest określone id
            ->whereHas( // Wyszukujemy konkretnej jobApplication z id równym przeslanemu
                'jobApplications',
                fn($query) => $query->where('user_id', '=', $user->id ?? $user) 
            )->exists(); // Zwraca true or false, w zależności czy powyższa kwerenda znajdzie odpowienią wartość
    }

    public function scopeFilter(Builder|QueryBuilder $query, array $filters) : Builder|QueryBuilder
    {
        return $query->when($filters['search'] ?? null, function($query, $search) {
            $query->where(function($query) use($search){
                $query->where("title","LIKE","%" . $search . "%")
                ->orWhere("description","LIKE","%". $search . "%")
                ->orWhereHas('employer', function($query) use($search)
                {
                    $query->where('company_name','LIKE','%'. $search . "%");
                });
            });
        })->when($filters['min_salary'] ?? null, function($query, $min_salary){
            $query->where('salary', '>=', $min_salary);
        })->when($filters['max_salary'] ?? null, function($query, $max_salary){
            $query->where('salary', '<=',$max_salary);
        })->when($filters['experience'] ?? null, function($query, $experience){
            $query->where('experience', $experience);
        })->when($filters['category'] ?? null, function($query, $category){
            $query->where('category', $category);
        });
    }

}
