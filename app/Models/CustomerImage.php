<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerImage extends Model
{
    protected $fillable = ['customer_id','image_path'];

    protected $appends = ['image_url'];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function getImageUrlAttribute(): string {
        return url('storage/' . $this->image_path);
    }
}
