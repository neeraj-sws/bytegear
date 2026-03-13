<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;
    protected $table = "expenses";

    protected $fillable = ['amount', 'user_id','expense_category_id','file_id'];

}
