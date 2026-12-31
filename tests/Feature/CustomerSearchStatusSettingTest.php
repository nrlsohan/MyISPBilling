<?php

namespace Tests\Feature;

use App\Livewire\CollectionEdit;
use App\Livewire\CustomerSummary;
use App\Livewire\MainSiteSetup;
use App\Livewire\Payment\Invoice;
use App\Livewire\PaymentCollection;
use App\Livewire\SMSSetup;
use App\Models\CollectionSummary;
use App\Models\CustomersInfo;
use App\Models\MainSiteData;
use App\Models\Reseller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerSearchStatusSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function createSuperAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'search-admin@isp.com',
            'mobile' => '01711112222',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole($role);

        return $admin;
    }

    protected function seedCustomersByStatus(): void
    {
        foreach (['active', 'pending', 'disable', 'free', 'inactive'] as $idx => $status) {
            CustomersInfo::create([
                'customer_unique_id' => 'SRCH-'.strtoupper($status),
                'customer_name' => 'TestSearch '.ucfirst($status),
                'mobile' => '0170000000'.$idx,
                'status' => $status,
            ]);
        }

        // Soft-deleted customer
        $trashed = CustomersInfo::create([
            'customer_unique_id' => 'SRCH-TRASHED',
            'customer_name' => 'TestSearch Trashed',
            'mobile' => '01700000099',
            'status' => 'active',
        ]);
        $trashed->delete();

        // Historical collection record for a permanently deleted customer
        CollectionSummary::create([
            'customer_collection_unique_id' => 'SRCH-HISTDEL',
            'collection_amount' => 500,
            'collection_date' => now(),
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'invoice_no' => 990001,
        ]);
    }

    #[Test]
    public function admin_can_configure_customer_search_statuses_via_site_setup_and_empty_is_rejected(): void
    {
        $admin = $this->createSuperAdmin();

        // Default when not yet configured returns all searchable statuses
        $this->assertSame(CustomersInfo::SEARCHABLE_STATUSES, CustomersInfo::getSearchAllowedStatuses());

        // Saving empty array is rejected by validation
        Livewire::actingAs($admin)
            ->test(MainSiteSetup::class)
            ->set('data.site_name', 'My ISP')
            ->set('data.portal_name', 'My Portal')
            ->set('data.site_locale', 'en')
            ->set('data.main_site_locale', 'en')
            ->set('data.customer_search_statuses', [])
            ->call('save')
            ->assertHasErrors(['data.customer_search_statuses']);

        // Using preset and saving persists to MainSiteData
        Livewire::actingAs($admin)
            ->test(MainSiteSetup::class)
            ->set('data.site_name', 'My ISP')
            ->set('data.portal_name', 'My Portal')
            ->set('data.site_locale', 'en')
            ->set('data.main_site_locale', 'en')
            ->call('setCustomerSearchPreset', 'active_pending')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(['active', 'pending'], CustomersInfo::getSearchAllowedStatuses());
    }

    #[Test]
    public function collection_pay_edit_invoice_summary_and_sms_search_respect_configured_statuses(): void
    {
        $admin = $this->createSuperAdmin();
        $this->seedCustomersByStatus();

        // 1. Restrict to ONLY ['active']
        MainSiteData::setValue('customer_search_statuses', ['active']);
        Cache::flush();

        $this->actingAs($admin);

        // PaymentCollection
        $payCol = Livewire::test(PaymentCollection::class)
            ->set('customer_list', 'TestSearch');
        $ids = collect($payCol->get('customers'))->pluck('customer_unique_id')->all();
        $this->assertSame(['SRCH-ACTIVE'], $ids);

        // CollectionEdit
        $colEdit = Livewire::test(CollectionEdit::class)
            ->set('customer_list', 'TestSearch');
        $ids = collect($colEdit->get('customers'))->pluck('customer_unique_id')->all();
        $this->assertSame(['SRCH-ACTIVE'], $ids);

        // Payment Invoice
        $inv = Livewire::test(Invoice::class)
            ->set('customer_list', 'TestSearch');
        $ids = collect($inv->get('customers'))->pluck('customer_unique_id')->all();
        $this->assertSame(['SRCH-ACTIVE'], $ids);

        // CustomerSummary (excludes trashed & historical deleted when 'deleted' is unchecked)
        $summary = Livewire::test(CustomerSummary::class)
            ->set('customer_list', 'SRCH-');
        $summaryIds = collect($summary->get('customers'))->pluck('customer_unique_id')->all();
        $this->assertSame(['SRCH-ACTIVE'], $summaryIds);

        // SMSSetup specific customer search
        $sms = Livewire::test(SMSSetup::class)
            ->set('searchCustomer', 'TestSearch');
        $smsIds = collect($sms->get('bulkSearchList'))->pluck('customer_unique_id')->all();
        $this->assertSame(['SRCH-ACTIVE'], $smsIds);

        // 2. Allow ['active', 'pending', 'disable']
        MainSiteData::setValue('customer_search_statuses', ['active', 'pending', 'disable']);
        Cache::flush();

        $payCol2 = Livewire::test(PaymentCollection::class)
            ->set('customer_list', 'TestSearch');
        $ids2 = collect($payCol2->get('customers'))->pluck('customer_unique_id')->sort()->values()->all();
        $this->assertSame(['SRCH-ACTIVE', 'SRCH-DISABLE', 'SRCH-PENDING'], $ids2);

        $sms2 = Livewire::test(SMSSetup::class)
            ->set('searchCustomer', 'TestSearch');
        $smsIds2 = collect($sms2->get('bulkSearchList'))->pluck('customer_unique_id')->sort()->values()->all();
        $this->assertSame(['SRCH-ACTIVE', 'SRCH-DISABLE', 'SRCH-PENDING'], $smsIds2);

        // 3. Allow ['active', 'deleted'] — CustomerSummary includes active + soft-deleted + historical deleted
        MainSiteData::setValue('customer_search_statuses', ['active', 'deleted']);
        Cache::flush();

        $summaryWithDel = Livewire::test(CustomerSummary::class)
            ->set('customer_list', 'SRCH-');
        $summaryDelIds = collect($summaryWithDel->get('customers'))->pluck('customer_unique_id')->sort()->values()->all();
        $this->assertSame(['SRCH-ACTIVE', 'SRCH-HISTDEL', 'SRCH-TRASHED'], $summaryDelIds);
    }

    #[Test]
    public function customer_search_preserves_reseller_isolation_with_status_filter(): void
    {
        $perm = Permission::firstOrCreate(['name' => 'payment-collection']);
        $role = Role::firstOrCreate(['name' => 'Reseller']);
        $role->givePermissionTo($perm);

        $u1 = User::create([
            'name' => 'Reseller A',
            'email' => 'resa@isp.com',
            'mobile' => '01711110001',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $u1->assignRole($role);
        $r1 = Reseller::create(['user_id' => $u1->id, 'company' => 'Res A', 'commission_percentage' => 10, 'balance' => 0, 'status' => 'active', 'phone' => '01711110001']);

        $u2 = User::create([
            'name' => 'Reseller B',
            'email' => 'resb@isp.com',
            'mobile' => '01711110002',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $u2->assignRole($role);
        $r2 = Reseller::create(['user_id' => $u2->id, 'company' => 'Res B', 'commission_percentage' => 10, 'balance' => 0, 'status' => 'active', 'phone' => '01711110002']);

        CustomersInfo::create([
            'reseller_id' => $r1->id,
            'customer_unique_id' => 'RA-001',
            'customer_name' => 'SharedName Active',
            'mobile' => '01755550001',
            'status' => 'active',
        ]);
        CustomersInfo::create([
            'reseller_id' => $r1->id,
            'customer_unique_id' => 'RA-002',
            'customer_name' => 'SharedName Pending',
            'mobile' => '01755550002',
            'status' => 'pending',
        ]);
        CustomersInfo::create([
            'reseller_id' => $r2->id,
            'customer_unique_id' => 'RB-001',
            'customer_name' => 'SharedName OtherReseller',
            'mobile' => '01755550003',
            'status' => 'active',
        ]);

        MainSiteData::setValue('customer_search_statuses', ['active']);
        Cache::flush();

        // Reseller A searching by name MUST ONLY see their own active customer (not their pending customer, and not Reseller B's active customer)
        $comp = Livewire::actingAs($u1)
            ->test(PaymentCollection::class)
            ->set('customer_list', 'SharedName');

        $ids = collect($comp->get('customers'))->pluck('customer_unique_id')->all();
        $this->assertSame(['RA-001'], $ids);
    }
}
