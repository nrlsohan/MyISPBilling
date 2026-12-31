<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomersInfo extends Model
{
    use HasFactory, SoftDeletes;

    public const SEARCHABLE_STATUSES = [
        'active',
        'pending',
        'disable',
        'free',
        'inactive',
        'deleted',
    ];

    /**
     * Return the list of customer statuses enabled for global customer search dropdowns
     * (Collection, Pay Edit, Payment Invoice, Customer Summary, SMS Search).
     *
     * @return array<int, string>
     */
    public static function getSearchAllowedStatuses(): array
    {
        $configured = MainSiteData::getValue('customer_search_statuses');

        if ($configured === null) {
            return self::SEARCHABLE_STATUSES;
        }

        if (is_string($configured)) {
            $decoded = json_decode($configured, true);
            $configured = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $configured)));
        }

        if (! is_array($configured)) {
            return self::SEARCHABLE_STATUSES;
        }

        $filtered = array_values(array_intersect(self::SEARCHABLE_STATUSES, array_map('strtolower', array_map('strval', $configured))));

        return ! empty($filtered) ? $filtered : ['active'];
    }

    protected $fillable = [
        'customer_unique_id',
        'customer_name',
        'contact_person',
        'parents_name',
        'spouse_name',
        'address',
        'email',
        'mobile',
        'alternative_mobile',
        'identification_no',
        'profession',
        'photo_url',
        'disable_count',
        'ppp_user_id',
        'connection_date',
        'package_id',
        'status',
        'reseller_id',
        // 'auto_disabled',
        // 'expired_date',
        // 'auto_disabled_month',
        // 'extra_date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($customer) {
            if ($customer->pppUser()->exists()) {
                throw new \Exception('Cannot delete customer because they are associated with an active PPPoE user. Please remove the PPPoE user first.');
            }
        });
    }
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUnderDisableLimit($query, $limit)
    {
        return $query->where('disable_count', '<', $limit);
    }

    public function scopeHasPPPUser($query)
    {
        return $query->whereNotNull('ppp_user_id');
    }

    public function pppUser()
    {
        return $this->belongsTo(PPPSecrets::class, 'ppp_user_id', 'id');
    }

    public function package()
    {
        return $this->belongsTo(PackageList::class, 'package_id', 'id');
    }

    public function customerAddress()
    {
        return $this->hasMany(CustomersAddress::class, 'customer_address_unique_id', 'customer_unique_id');
    }

    public function paymentSummary()
    {
        return $this->hasMany(PaymentSummary::class, 'customer_payment_unique_id', 'customer_unique_id');
    }

    public function inventoryAssignments()
    {
        return $this->hasMany(\Plugins\InventoryManager\Models\InventoryAssignment::class, 'customer_id');
    }

    public function activeAssignedItems()
    {
        return $this->hasMany(\Plugins\InventoryManager\Models\InventoryItem::class, 'assigned_customer_id')->where('status', 'deployed');
    }

    public function collectionSummary()
    {
        return $this->hasMany(CollectionSummary::class, 'customer_collection_unique_id', 'customer_unique_id');
    }

    public function billing()
    {
        return $this->belongsTo(BillingInfo::class, 'customer_unique_id', 'customer_bill_unique_id');
    }

    public function official()
    {
        return $this->belongsTo(OfficialInfo::class, 'customer_unique_id', 'customer_office_unique_id');
    }

    public function scopeApplySearchStatusFilter($query, ?array $statuses = null)
    {
        $allowed = $statuses ?? self::getSearchAllowedStatuses();

        return $query->whereIn('customers_infos.status', $allowed);
    }

    public function scopeSearch($query, $search)
    {
        $like = '%'.trim((string) $search).'%';

        return $query->where(function ($q) use ($like) {
            $q->where('customers_infos.customer_unique_id', 'like', $like)
                ->orWhere('customers_infos.customer_name', 'like', $like)
                ->orWhere('customers_infos.email', 'like', $like)
                ->orWhere('customers_infos.mobile', 'like', $like)
                ->orWhere('customers_infos.alternative_mobile', 'like', $like)
                ->orWhereHas('pppUser', function ($pq) use ($like) {
                    $pq->where('username', 'like', $like);
                });
        });
    }

    public function reseller()
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }
}
