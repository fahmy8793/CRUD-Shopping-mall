<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'brand_name','brand_logo_path','company_name','tax_number',
        'contact_name','contact_phone','company_address',
        'building','floor','start_date','end_date'
    ];

    protected $appends = ['status','brand_logo_url'];

    public function images() {
        return $this->hasMany(CustomerImage::class);
    }

    public function getStatusAttribute(): string {
        $end = $this->end_date;
        if (!$end) return 'Active';
        return ($end >= now()->toDateString()) ? 'Active' : 'Expired';
    }

    public function getBrandLogoUrlAttribute(): ?string {
        return $this->brand_logo_path ? url('storage/' . $this->brand_logo_path) : null;
    }
}
