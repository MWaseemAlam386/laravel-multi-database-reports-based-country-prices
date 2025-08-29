<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Define the table name (optional if it's the default `carts` table)
    protected $table = 'carts';

    // Define the fillable fields (the columns we will mass assign)
    protected $fillable = [
        'user_id',
        'database',
        'report_id',
        'amount',
    ];

    /**
     * Define the relationship between Cart and User.
     * A Cart item belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Define the relationship between Cart and Report.
     * A Cart item belongs to a Report.
     */
    // public function report()
    // {
    //     return $this->belongsTo(Report::class);
    // }
}
