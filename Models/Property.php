<?php

namespace App\Models;

use App\Jobs\ApplyWatermark;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Queue;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Property extends Model implements HasMedia
{
    use HasFactory, HasUuids, InteractsWithMedia, Sluggable;

    protected $fillable = [
        'code',
        'for',
        'type',
        'slug',
        'name',
        'location',
        'city',
        'price',
        'description',
        'youtube_link',
        'tiktok_link',
        'user_id',
        'views',
        'area',
        'is_featured',
        'is_premium',
        'features',
        'owner_name',
        'phone_number',
        'reference',
        'remarks',
        'reported_by',
        'on_calling'

    ];

    protected $casts = [
        'features' => 'array',
    ];

    protected static function booted()
    {
        parent::boot();
        static::creating(function ($property) {
            if (!$property->description) {
                static::propertyDescription($property);
            }
        });
        static::updating(function ($property) {
            if (!$property->description) {
                static::propertyDescription($property);
            }
        });

        static::saving(function ($property) {
            // Check if the status is being changed to "sold"
            if ($property->isDirty('for') && $property->for === 'sold') {
                // Set the "sold_date" to the current date
                $property->sold_date = now();
            }
        });
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class);
    }

    public function scopeWithMostViewsAndLikes($query)
    {
        return $query
            ->orderByDesc('views');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }

    public function scopeSale($query)
    {
        return $query->where('for', 'sale');
    }

    public function scopeRent($query)
    {
        return $query->where('for', 'rent');
    }

    public function scopeApartment($query)
    {
        return $query->where('type', 'apartment');
    }

    public function scopeLand($query)
    {
        return $query->where('type', 'land');
    }

    public function scopeHouse($query)
    {
        return $query->where('type', 'house');
    }

    public function scopeCommercialProperty($query)
    {
        return $query->where('type', 'commericalproperty');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        // Only queue watermark if media exists and is an image
        if ($media && $media->mime_type && str_starts_with($media->mime_type, 'image/')) {
            // Add random delay between 10-60 seconds to spread load and prevent connection exhaustion
            $delay = now()->addSeconds(rand(10, 60));

            ApplyWatermark::dispatch($media)
                ->delay($delay);
        }
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }

    protected static function propertyDescription($property): void
    {
        // $features = $property->features;
        // $finalDescription = '';

        // foreach ($features as $feature) {
        //     $value = $feature['value'];
        //     $featureName = $feature['name'];

        //     $finalDescription .= self::createDesc($value, $property->location, $property->type, $featureName) . '<br>';
        // }

        // $property->description = $finalDescription;
        $property->description = 'description field';
    }

    protected static function createDesc($value, $location, $houseType, $feature)
    {
        $propertyDescriptions = [
            'land size' => [
                "A piece of land measuring $value is available for sale in $location.",
                "This land spans $value and is located in $location.",
                "$value of land is up for sale in $location.",
            ],
            'furnishing' => [
                "This $houseType comes fully furnished for your comfort and convenience.",
                "Enjoy the tastefully furnished interior of this $houseType.",
                "The furnishing in this $houseType adds an elegant touch to your living space.",
            ],
            'bedroom' => [
                "This $houseType boasts $value spacious bedrooms.",
                "There are a total of $value bedrooms in this $houseType.",
                "$value comfortable bedrooms are available in this $houseType.",
            ],
            'kitchen' => [
                'The modern kitchen is equipped with advanced kitchen appliances.',
                "The $houseType features a well-appointed kitchen",
            ],
            'living room' => [
                'Relax in the inviting living room.',
                'The spacious living room is perfect for entertaining guests.',
                "Enjoy family time in the cozy living room of this $houseType.",
            ],
            'bathroom' => [
                "This property includes $value bathrooms with [bathroom amenities].",
                "There are $value well-maintained bathrooms in this $houseType.",
                'Pamper yourself in the luxurious bathrooms.',
            ],
            'floor' => [
                "This $houseType has $value stories.",
                "Enjoy the convenience of a $value-story $houseType.",
                "Explore the charm of this $houseType with $value stories.",
            ],
            'house area' => [
                "The total area of this house is $value.",
                "This $houseType has a spacious area of $value.",
                "Spread across $value square feet, this property offers ample space for your needs.",
            ],
            'house type' => [
                "A beautiful $houseType with $value stories is available for sale in $location.",
                "This $houseType offers a perfect blend of comfort and style.",
                "Explore the charm of this $houseType with $value stories.",
            ],
            'faced' => [
                "This property is oriented to the $value.",
                "Enjoy the sunrise with a property that faces $value.",
                "The $houseType is strategically positioned with a $value orientation.",
            ],
            'parking' => [
                'Ample parking space is provided for your convenience.',
                'You will find plenty of parking space for your vehicles.',
                'Park your car securely in the spacious parking area.',
            ],
            'road access' => [
                'This property is located on a $value road.',
                'Access to this property is via a $value road.',
                'Situated along a $value road, this property offers convenience and accessibility.'
            ],
            'build year' => [
                "This property was built in $value.",
                "Constructed in $value, this property boasts a timeless design.",
                "Built $value years ago, this property combines modern amenities with classic architecture.",
            ],
        ];

        return $propertyDescriptions[$feature][array_rand($propertyDescriptions[$feature])];
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
