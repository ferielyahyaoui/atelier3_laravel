<?php
class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock'];
    public function category()
{
    return $this->belongsTo(Category::class);
}

}
