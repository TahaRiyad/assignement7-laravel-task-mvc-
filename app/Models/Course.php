<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Course extends Model {
    use HasFactory;
    protected $fillable = ['title','description','price','duration'];
    protected function casts(): array { return ['price'=>'decimal:2','duration'=>'integer']; }
    public function students(): HasMany { return $this->hasMany(Student::class); }
}
